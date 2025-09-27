<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        return Question::with('answers')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'theme_id' => 'required|exists:themes,id',
            'text' => 'required|string',
            'type' => 'required|in:single,multi',
        ]);

        return Question::create($validated);
    }

    public function show(Question $question)
    {
        return $question->load('answers');
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'theme_id' => 'sometimes|exists:themes,id',
            'text' => 'sometimes|string',
            'type' => 'sometimes|in:single,multi',
        ]);

        $question->update($validated);
        return $question;
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return response()->json(['message' => 'Question supprimée']);
    }
}
