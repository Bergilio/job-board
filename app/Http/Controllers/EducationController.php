<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EducationController extends Controller
{

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:1900|max:'.(date('Y')+10),
        ]);

        $education = Auth::user()->jobSeeker->education()->create($validated);

        return response()->json([
            'success' => true, 
            'message' => 'Educação adicionada.', 
            'item' => $education
        ]);
    }

    public function update(Request $request, $id)
    {
        $education = Education::findOrFail($id);

        if ($education->job_seeker_id !== Auth::user()->user_id) {
            return response()->json(['success' => false, 'message' => 'Não autorizado'], 403);
        }

        $validated = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:1900|max:'.(date('Y')+10),
        ]);

        $education->update($validated);

        return response()->json([
            'success' => true, 
            'message' => 'Educação atualizada.', 
            'item' => $education
        ]);
    }

    public function destroy($id)
    {
        $edu = Education::findOrFail($id);
        
        if ($edu->job_seeker_id !== Auth::user()->user_id) {
            return response()->json(['success' => false, 'message' => 'Não autorizado'], 403);
        }
        
        $edu->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Educação removida.'
        ]);
    }
}