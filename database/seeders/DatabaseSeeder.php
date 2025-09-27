<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Phase;
use App\Models\Theme;
use App\Models\Question;
use App\Models\Answer;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Phase
        $phase = Phase::create([
            'title' => 'Phase 1 : Initiation',
            'description' => 'Introduction au quiz',
            'weight' => 1,
            'order' => 1,
        ]);

        // Thème
        $theme = Theme::create([
            'phase_id' => $phase->id,
            'title' => 'Programmation',
            'description' => 'Bases de la programmation',
            'order' => 1,
        ]);

        // Question
        $question = Question::create([
            'theme_id' => $theme->id,
            'text' => 'Quelle est la bonne boucle en PHP pour afficher 0 à 9 ?',
            'type' => 'single',
        ]);

        // Réponses
        Answer::create([
            'question_id' => $question->id,
            'text' => 'for(i=0; i<10; i++)',
            'is_correct' => false,
        ]);

        Answer::create([
            'question_id' => $question->id,
            'text' => 'for($i=0; $i<10; $i++)',
            'is_correct' => true,
        ]);

        Answer::create([
            'question_id' => $question->id,
            'text' => 'foreach(range(0,9) as $i)',
            'is_correct' => true,
        ]);
    }
}
