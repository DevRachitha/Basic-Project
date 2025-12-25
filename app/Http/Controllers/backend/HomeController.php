<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Clarify;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Usability;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class HomeController extends Controller
{
    public function allFeatures()
    {
        $features = Feature::latest()->get();
        return view('admin.backend.features.all_features', compact('features'));
    }
    public function addFeatures()
    {
        return view('admin.backend.features.add_features');
    }
    public function storeFeatures(Request $request)
    {
        $features = Feature::create([
            'title' => $request->title,
            'icon' => $request->icon,
            'description' => $request->description,
        ]);
        $features->save();
        $notification = array('message' => 'Features added ', 'alert-type' => 'success');


        return redirect()->route('all.features')->with($notification);
    }
    public function editFeatures($id)
    {
        $feature = Feature::findOrFail($id);
        return view('admin.backend.features.edit_features', compact('feature'));
    }
    public function updateFeatures(Request $request)
    {
        $id = $request->id;
        Feature::findOrFail($id)->update([
            'title' => $request->title,
            'icon' => $request->icon,
            'description' => $request->description,
        ]);
        $notification = array('message' => 'Feature  Updated ', 'alert-type' => 'success');

        return redirect()->route('all.features')->with($notification);
    }
    public function deleteFeatures($id)
    {
        $feature = Feature::findOrFail($id);
        $feature->delete();
        $notification = array('message' => 'Review  deleted ', 'alert-type' => 'success');

        return redirect()->back()->with($notification);
    }
    public function allClarifies()
    {
        $clarifies = Clarify::find(1);
        return view('admin.backend.clarifies.get_clarifies', compact('clarifies'));
    }
    public function updateClarifies(Request $request)
    {
        $clarify_id = $request->id;
        $clarify = Clarify::find($clarify_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(302, 618)->save(public_path('upload/clarify/' . $name_gen));
            $save_url = 'upload/clarify/' . $name_gen;

            if (file_exists(public_path($clarify->image))) {
                @unlink(public_path($clarify->image));
            }


            Clarify::findOrFail($clarify_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url
            ]);

            $notification = array('message' => 'Clarify  Updated ', 'alert-type' => 'success');

            return redirect()->back()->with($notification);
        } else {
            Clarify::findOrFail($clarify_id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $notification = array('message' => 'Clarify  Updated ', 'alert-type' => 'success');

            return redirect()->back()->with($notification);
        }
    }

    public function allUsabilities()
    {
        $usabilities = Usability::find(1);
        return view('admin.backend.usability.get_usability', compact('usabilities'));
    }
    public function updateUsabilities(Request $request)
    {
        $usability_id = $request->id;
        $usability = Usability::find($usability_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(560, 400)->save(public_path('upload/usability/' . $name_gen));
            $save_url = 'upload/usability/' . $name_gen;

            if (file_exists(public_path($usability->image))) {
                @unlink(public_path($usability->image));
            }


            Usability::findOrFail($usability_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'image' => $save_url,
                'youtube' => $request->youtube,
                'link' => $request->link
            ]);

            $notification = array('message' => 'Usability  Updated ', 'alert-type' => 'success');

            return redirect()->back()->with($notification);
        } else {
            Usability::findOrFail($usability_id)->update([
                'title' => $request->title,
                'description' => $request->description,
                'youtube' => $request->youtube,
                'link' => $request->link
            ]);

            $notification = array('message' => 'Usability  Updated ', 'alert-type' => 'success');

            return redirect()->back()->with($notification);
        }
    }
    public function allFaqs()
    {
        $faqs = Faq::latest()->get();
        return view('admin.backend.faqs.all_faqs', compact('faqs'));
    }
    public function addFaqs()
    {
        return view('admin.backend.faqs.add_faqs');
    }
    public function storeFaqs(Request $request)
    {
        $faqs = Faq::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        $faqs->save();

        $notification = array('message' => 'Faqs added ', 'alert-type' => 'success');


        return redirect()->route('get.faqs')->with($notification);
    }
    public function editFaqs($id)
    {
        $faqId = Faq::findOrFail($id);
        return view('admin.backend.faqs.edit_faqs', compact('faqId'));
    }
    public function updateFaqs(Request $request)
    {
        $id = $request->id;
        Faq::findOrFail($id)->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        $notification = array('message' => 'Faqs updated ', 'alert-type' => 'success');


        return redirect()->route('get.faqs')->with($notification);
    }
    public function deleteFaqs($id)
    {
        $faqId = Faq::findOr($id);
        $faqId->delete();

        $notification = array('message' => 'Faqs deleted ', 'alert-type' => 'success');


        return redirect()->route('get.faqs')->with($notification);
    }
}
