<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SkillController extends Controller
{

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'level' => 'required|in:Beginner,Intermediate,Advanced,Expert'
        ]);

        $skill = Skill::firstOrCreate(
            ['name' => $validated['name']], 
            ['level' => $validated['level']]
        );

        Auth::user()->jobSeeker->skills()->syncWithoutDetaching([$skill->skill_id]);

        return response()->json([
            'success' => true, 
            'message' => 'Skill adicionada.', 
            'item' => $skill
        ]);
    }

    public function destroy($id)
    {
        Auth::user()->jobSeeker->skills()->detach($id);
        
        return response()->json([
            'success' => true, 
            'message' => 'Skill removed from profile.'
        ]);
    }
}