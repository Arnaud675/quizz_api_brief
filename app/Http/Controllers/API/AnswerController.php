<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function index()
    {
        return Answer::with('question')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'text' => 'required|string',
            'is_correct' => 'boolean',
        ]);

        return Answer::create($validated);
    }

    public function show(Answer $answer)
    {
        return $answer->load('question');
    }

    public function update(Request $request, Answer $answer)
    {
        $validated = $request->validate([
            'question_id' => 'sometimes|exists:questions,id',
            'text' => 'sometimes|string',
            'is_correct' => 'boolean',
        ]);

        $answer->update($validated);
        return $answer;
    }

    public function destroy(Answer $answer)
    {
        $answer->delete();
        return response()->json(['message' => 'Réponse supprimée']);
    }
}
