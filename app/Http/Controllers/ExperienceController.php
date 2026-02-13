<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function experienceadd(Request $request)
    {
        $request->validate([
            'caption' => 'required|string|max:255',
            'topic' => 'required',
            'is_active' => 'boolean'
        ]);

        Experience::create([
            'caption' => $request->caption,
            'topic' => $request->topic,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('experiencelisteView')->with('success', 'Blog kaydedildi.');
    }

    public function experienceView()
    {
        $experiencedata['experience'] = Experience::where('is_active', 1)->get();
        return view('admin.blogislemleri.experience', $experiencedata);
    }

    public function experiencelisteView()
    {
        $experiencedata['experience'] = Experience::all();
        return view('admin.blogislemleri.experiencelist', $experiencedata);
    }


    public function experienceUpdate(Request $request, $id)
    {
        $request->validate([
            'caption' => 'required|string|max:255',
            'topic' => 'required|string',
            'is_active' => 'nullable|boolean'
        ]);

        $experience = Experience::findOrFail($id);
        $experience->caption = $request->caption;
        $experience->topic = $request->topic;
        $experience->is_active = $request->has('is_active') ? 1 : 0;
        $experience->save();

        return response()->json(['message' => 'Experience updated successfully']);
    }

    public function experienceDestroy($id)
    {
        $experience = Experience::findOrFail($id);
        $experience->delete();

        return response()->json(['message' => 'Experience deleted successfully']);
    }
}
