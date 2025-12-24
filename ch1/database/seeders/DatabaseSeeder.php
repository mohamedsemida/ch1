<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        Question::create([
            'question_text' => 'What is 2 + 2?',
            'option_a' => '3',
            'option_b' => '4',
            'option_c' => '5',
            'option_d' => '6',
            'correct_option' => 'b',
            'marks' => 1
        ]);

        Question::create([
            'question_text' => 'What is the capital of France?',
            'option_a' => 'Paris',
            'option_b' => 'London',
            'option_c' => 'Berlin',
            'option_d' => 'Rome',
            'correct_option' => 'a',
            'marks' => 1
        ]);
    }
}
