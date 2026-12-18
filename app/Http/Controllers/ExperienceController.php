<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExperienceController extends Controller
{
    // 1. STORE (Adicionar)
    public function store(Request $request)
    {
        // AQUI ESTAVAM A FALTAR AS REGRAS:
        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'summary' => 'nullable|string|max:1000',
        ]);

        $experience = Auth::user()->jobSeeker->experience()->create($validated);

        return response()->json([
            'success' => true, 
            'message' => 'Experiência adicionada.', 
            'item' => $experience
        ]);
    }

    // 2. UPDATE (Editar)
    public function update(Request $request, $id)
    {
        $experience = \App\Models\Experience::findOrFail($id);

        // Segurança
        if ($experience->job_seeker_id !== Auth::user()->user_id) {
            return response()->json(['success' => false, 'message' => 'Não autorizado'], 403);
        }

        // AQUI TAMBÉM PRECISA DAS REGRAS:
        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'summary' => 'nullable|string|max:1000',
        ]);

        $experience->update($validated);

        return response()->json([
            'success' => true, 
            'message' => 'Experiência atualizada.', 
            'item' => $experience
        ]);
    }

    // 3. DESTROY (Eliminar)
    public function destroy($id)
    {
        $experience = Experience::findOrFail($id);

        if ($experience->job_seeker_id !== Auth::user()->user_id) {
            return response()->json(['success' => false, 'message' => 'Não autorizado'], 403);
        }

        $experience->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Experiência removida.'
        ]);
    }
}