<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function start() {
        $questions = Question::all();
        return view('exam.start', compact('questions'));
    }

    public function submit(Request $request) {
        $submitted = $request->input('answers', []);
        $score = 0;
        $total_marks = 0;

        foreach(Question::all() as $question){
            $total_marks += $question->marks;
            if(isset($submitted[$question->id]) && $submitted[$question->id] == $question->correct_option){
                $score += $question->marks;
            }
        }

        return view('exam.result', compact('score', 'total_marks'));
    }
}
