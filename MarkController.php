<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use App\Models\Student;
use Illuminate\Http\Request;
use PDF;

class MarkController extends Controller
{
  public function index()
{
    $marks = Mark::with('student')->get(); // eager load student
    $students = Student::all(); // for dropdown in add/edit form
    return view('marks.index', compact('marks', 'students'));
}

    public function store(Request $request) {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'tamil' => 'required|numeric|min:0|max:100',
            'maths' => 'required|numeric|min:0|max:100',
            'english' => 'required|numeric|min:0|max:100',
            'social' => 'required|numeric|min:0|max:100',
            'science' => 'required|numeric|min:0|max:100',
        ]);

        $total = $request->tamil + $request->maths + $request->english + $request->social + $request->science;
        $percentage = $total / 5;
        $grade = $percentage >= 90 ? 'A+' :
                 ($percentage >= 80 ? 'A' :
                 ($percentage >= 70 ? 'B+' :
                 ($percentage >= 60 ? 'B' : 'C')));

        Mark::create([
            'student_id' => $request->student_id,
            'tamil' => $request->tamil,
            'maths' => $request->maths,
            'english' => $request->english,
            'social' => $request->social,
            'science' => $request->science,
            'total' => $total,
            'percentage' => $percentage,
            'grade' => $grade
        ]);

        return redirect()->back()->with('success', 'Mark saved successfully!');
    }

    public function edit(Mark $mark) {
        $students = Student::all();
        return view('marks.edit', compact('mark', 'students'));
    }

    public function update(Request $request, Mark $mark) {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'tamil' => 'required|numeric|min:0|max:100',
            'maths' => 'required|numeric|min:0|max:100',
            'english' => 'required|numeric|min:0|max:100',
            'social' => 'required|numeric|min:0|max:100',
            'science' => 'required|numeric|min:0|max:100',
        ]);

        $total = $request->tamil + $request->maths + $request->english + $request->social + $request->science;
        $percentage = $total / 5;
        $grade = $percentage >= 90 ? 'A+' :
                 ($percentage >= 80 ? 'A' :
                 ($percentage >= 70 ? 'B+' :
                 ($percentage >= 60 ? 'B' : 'C')));

        $mark->update([
            'student_id' => $request->student_id,
            'tamil' => $request->tamil,
            'maths' => $request->maths,
            'english' => $request->english,
            'social' => $request->social,
            'science' => $request->science,
            'total' => $total,
            'percentage' => $percentage,
            'grade' => $grade
        ]);

        return redirect()->route('marks.index')->with('success', 'Mark updated successfully!');
    }

    public function destroy(Mark $mark) {
        $mark->delete();
        return redirect()->back()->with('success', 'Mark deleted successfully!');
    }

    public function download($id) {
        $mark = Mark::with('student')->findOrFail($id);
        $pdf = PDF::loadView('marks.pdf', compact('mark'));
        return $pdf->download(($mark->name) . '_Marksheet.pdf');
    }
}
