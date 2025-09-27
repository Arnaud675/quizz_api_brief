<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Phase;
use Illuminate\Http\Request;

class PhaseController extends Controller
{
    public function index()
    {
        return Phase::with('themes.questions.answers')->orderBy('order')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'weight' => 'required|integer',
            'order' => 'nullable|integer',
        ]);

        return Phase::create($validated);
    }

    public function show(Phase $phase)
    {
        return $phase->load('themes.questions.answers');
    }

    public function update(Request $request, Phase $phase)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'weight' => 'sometimes|integer',
            'order' => 'nullable|integer',
        ]);

        $phase->update($validated);
        return $phase;
    }

    public function destroy(Phase $phase)
    {
        $phase->delete();
        return response()->json(['message' => 'Phase supprimée']);
    }
}
