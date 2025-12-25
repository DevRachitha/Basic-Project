<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;



class ReviewController extends Controller
{
    public function allReviews()
    {
        $review = Review::latest()->get();
        return view('admin.backend.review.all_review', compact('review'));
    }
    public function addReviews()
    {
        return view('admin.backend.review.add_review');
    }
    public function storeReviews(Request $request)
    {
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(60, 60)->save(public_path('upload/review/' . $name_gen));
            $save_url = 'upload/review/' . $name_gen;


            Review::create([
                'name' => $request->name,
                'position' => $request->position,
                'message' => $request->message,
                'image' => $save_url
            ]);
        }
        $notification = array('message' => 'Review  added ', 'alert-type' => 'success');


        return redirect()->route('all.review')->with($notification);
    }
    public function editReviews(Request $request, $id)
    {
        $review = Review::findOrFail($id);
        return view('admin.backend.review.edit_review', compact('review'));
    }
    public function updateReviews(Request $request)
    {
        $rev_id = $request->id;

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(60, 60)->save(public_path('upload/review/' . $name_gen));
            $save_url = 'upload/review/' . $name_gen;


            Review::findOrFail($rev_id)->update([
                'name' => $request->name,
                'position' => $request->position,
                'message' => $request->message,
                'image' => $save_url
            ]);

            $notification = array('message' => 'Review  Updated ', 'alert-type' => 'success');

            return redirect()->route('all.review')->with($notification);
        } else {
            Review::findOrFail($rev_id)->update([
                'name' => $request->name,
                'position' => $request->position,
                'message' => $request->message,
            ]);

            $notification = array('message' => 'Review  Updated ', 'alert-type' => 'success');

            return redirect()->route('all.review')->with($notification);
        }
    }
    public function deleteReviews($id)
    {
        $deleteID = Review::findOrFail($id);
        $img = $deleteID->image;
        unlink($img);

        $deleteID->delete();
        $notification = array('message' => 'Review  deleted ', 'alert-type' => 'success');

        return redirect()->back()->with($notification);
    }
}
