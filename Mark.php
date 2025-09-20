<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mark extends Model
{
    use HasFactory;

    protected $fillable = [
           'student_id',
        'name',
        'tamil',
        'maths',
        'english',
        'social',
        'science',
        'total',
        'percentage',
        'grade'
    ];

    protected static function booted()
    {
        static::saving(function ($mark) {
            $mark->calculateResults();
        });
    }

    public function calculateResults()
    {
        $this->total = $this->tamil + $this->maths + $this->english + $this->social + $this->science;
        $this->percentage = ($this->total / 500) * 100;
        $this->grade = $this->calculateGrade();
    }

    protected function calculateGrade()
    {
        if ($this->tamil < 40 || $this->maths < 40 || $this->english < 40 ||
            $this->social < 40 || $this->science < 40) {
            return 'Fail';
        }

        if ($this->percentage >= 90) return 'A+';
        if ($this->percentage >= 75) return 'A';
        if ($this->percentage >= 60) return 'B';
        if ($this->percentage >= 40) return 'C';
        return 'F';
    }
public function student()
{
    return $this->belongsTo(Student::class);
}



public function index()
{
    $marks = Mark::with('student')->get();
    return view('marks.index', compact('marks'));
}

}
