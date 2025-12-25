<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class TeamController extends Controller
{
    public function allTeam()
    {
        $teams = Team::latest()->get();
        return view('admin.backend.team.all_team', compact('teams'));
    }
    public function addTeam()
    {
        return view('admin.backend.team.add_team');
    }
    public function storeTeam(Request $request)
    {
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306, 400)->save(public_path('upload/team/' . $name_gen));
            $save_url = 'upload/team/' . $name_gen;


            Team::create([
                'name' => $request->name,
                'position' => $request->position,
                'image' => $save_url
            ]);
        }
        $notification = array('message' => 'Team  added ', 'alert-type' => 'success');


        return redirect()->route('our.team')->with($notification);
    }
    public function editTeam($id)
    {
        $teamId = Team::findOrFail($id);
        return view('admin.backend.team.edit_team', compact('teamId'));;
    }
    public function updateTeam(Request $request)
    {
        $team_id = $request->id;
        $team = Team::find($team_id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->read($image);
            $img->resize(306, 618)->save(public_path('upload/team/' . $name_gen));
            $save_url = 'upload/team/' . $name_gen;

            if (file_exists(public_path($team->image))) {
                @unlink(public_path($team->image));
            }


            Team::findOrFail($team_id)->update([
                'name' => $request->name,
                'position' => $request->position,
                'image' => $save_url
            ]);

            $notification = array('message' => 'Slider  Updated ', 'alert-type' => 'success');

            return redirect()->back()->with($notification);
        } else {
            Team::findOrFail($team_id)->update([
                'name' => $request->name,
                'position' => $request->position,
            ]);

            $notification = array('message' => 'Team  Updated ', 'alert-type' => 'success');

            return redirect()->route('our.team')->with($notification);
        }
    }
    public function deleteTeam($id)
    {
        $deleteID = Team::findOrFail($id);
        $img = $deleteID->image;
        unlink($img);

        Team::findOrFail($id)->delete();
        $notification = array('message' => 'Team  deleted ', 'alert-type' => 'success');

        return redirect()->back()->with($notification);
    }
}
