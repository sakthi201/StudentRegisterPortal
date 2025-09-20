<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MarksheetMail;
use App\Models\Student;
use PDF;

class EmaillistController  extends Controller
{
    // Show marks dashboard
    public function index()
    {
        $students = Student::all();
        return view('emaillist.index', compact('students'));


    }

    // Send Email with PDF
   public function sendEmail(Request $request)
{
    $student = Student::findOrFail($request->student_id);

    // Generate PDF
    $pdf = Pdf::loadView('marks.pdf', [
        'student' => $student,
        'date' => now()->format('d-m-Y') 
    ]);

    // Save temporary PDF
    $filePath = storage_path('app/public/marksheet.pdf');
    $pdf->save($filePath);

    // Send email with attachment
    Mail::to($request->email)->send(new MarksheetMail(
        $student,
        $request->subject,
        $request->message,
        $filePath
    ));

    return response()->json(['success' => true, 'message' => 'Email sent successfully!']);
}
}
