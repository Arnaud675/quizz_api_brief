<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        return Theme::with('questions.answers')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phase_id' => 'required|exists:phases,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        return Theme::create($validated);
    }

    public function show(Theme $theme)
    {
        return $theme->load('questions.answers');
    }

    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'phase_id' => 'sometimes|exists:phases,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $theme->update($validated);
        return $theme;
    }

    public function destroy(Theme $theme)
    {
        $theme->delete();
        return response()->json(['message' => 'Thème supprimé']);
    }
}
