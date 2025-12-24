<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    // Show all questions
    public function index() {
        $questions = Question::all();
        return view('questions.index', compact('questions'));
    }

    // Show create form
    public function create() {
        return view('questions.create');
    }

    // Store new question
    public function store(Request $request) {
        Question::create($request->all());
        return redirect()->route('questions.index');
    }

    // Show edit form
    public function edit(Question $question) {
        return view('questions.edit', compact('question'));
    }

    // Update question
    public function update(Request $request, Question $question) {
        $question->update($request->all());
        return redirect()->route('questions.index');
    }

    // Delete question
    public function destroy(Question $question) {
        $question->delete();
        return redirect()->route('questions.index');
    }
}
