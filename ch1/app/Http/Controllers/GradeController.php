<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grade;

class GradeController extends Controller
{
    // Grades view grouped by term
    public function index()
    {
        $grades = Grade::all()->groupBy('term');
        return view('grades.index', compact('grades'));
    }

    // Show create form
    public function create()
    {
        return view('grades.create');
    }

    // Store new grade
    public function store(Request $request)
    {
        $request->validate([
            'course_code'=>'required',
            'course_title'=>'required',
            'credit_hours'=>'required|numeric',
            'grade'=>'required|numeric',
            'term'=>'required'
        ]);

        Grade::create($request->all());

        return redirect()->route('grades.index')->with('success', 'Grade added successfully.');
    }

    // Show edit form
    public function edit(Grade $grade)
    {
        return view('grades.edit', compact('grade'));
    }

    // Update grade
    public function update(Request $request, Grade $grade)
    {
        $request->validate([
            'course_code'=>'required',
            'course_title'=>'required',
            'credit_hours'=>'required|numeric',
            'grade'=>'required|numeric',
            'term'=>'required'
        ]);

        $grade->update($request->all());

        return redirect()->route('grades.index')->with('success', 'Grade updated successfully.');
    }

    // Delete grade
    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('grades.index')->with('success', 'Grade deleted successfully.');
    }
}
