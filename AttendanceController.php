<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student; // Make sure this model exists
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::latest()->get();
        $presentCount = Attendance::where('status', 'Present')->count();
        $absentCount = Attendance::where('status', 'Absent')->count();
        $TotalCount = Attendance::count();

        // Fetch all students for dropdown
        $students = Student::orderBy('name')->get();

        return view('attendance.index', compact(
            'attendances',
            'presentCount',
            'absentCount',
            'TotalCount',
            'students'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'reg_no' => 'required|string|max:255|unique:attendances,reg_no',
            'date' => 'required|date',
            'status' => 'required|in:Present,Absent',
        ]);

        Attendance::create($validated);

        return response()->json(['success' => true]);
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'reg_no' => 'required|string|max:255|unique:attendances,reg_no,' . $attendance->id,
            'date' => 'required|date',
            'status' => 'required|in:Present,Absent',
        ]);

        $attendance->update($validated);

        return response()->json(['success' => true]);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return response()->json(['success' => true]);
    }
}

