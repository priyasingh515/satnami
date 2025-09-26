<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManagementTeam;

class ManagementController extends Controller
{
    //

    public function index(){
        $teams = ManagementTeam::get();
        return view('admin.management.index',compact('teams'));
    }

    public function create(){
        return view('admin.management.create');
    }

   public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation'  => 'required|string|max:255',
            'photo'      => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Step 1: upload file
        $file      = $request->file('photo');
        $file_name = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/all'), $file_name);

        // Step 2: save file record in uploads table
        $upload = \App\Models\Upload::create([
            'file_name' => 'uploads/all/' . $file_name,
        ]);

        // Step 3: save in teams table
        ManagementTeam::create([
            'name' => $request->name,
            'designation'  => $request->designation,
            'photo'      => $upload->id, // store only ID
        ]);

        return redirect()->route('manage.index')->with('success', 'Team Member Added Successfully!');
    }

    public function edit($id){
        $Teams = ManagementTeam::findOrFail($id);
        return view('admin.management.edit',compact('Teams'));
    }

    public function update(Request $request, $id)
    {
        $team = ManagementTeam::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $photo_id = $team->photo; // old photo ID

        // अगर नई photo upload की गई है
        if ($request->hasFile('photo')) {
            $file      = $request->file('photo');
            $file_name = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/all'), $file_name);

            $upload = \App\Models\Upload::create([
                'file_name' => 'uploads/all/' . $file_name,
            ]);

            $photo_id = $upload->id;
        }

        $team->update([
            'name'        => $request->name,
            'designation' => $request->designation,
            'photo'       => $photo_id,
        ]);

        return redirect()->route('manage.index')->with('success', 'Team Member Updated Successfully!');
    }

    public function destroy($id)
    {
        $team = ManagementTeam::findOrFail($id);

        // delete old photo file if exists
        if ($team->photo && \App\Models\Upload::find($team->photo)) {
            $upload = \App\Models\Upload::find($team->photo);
            if (file_exists(public_path($upload->file_name))) {
                unlink(public_path($upload->file_name));
            }
            $upload->delete();
        }

        $team->delete();

        return response()->json(['success' => 'Team Member Deleted Successfully!']);
    }
}
