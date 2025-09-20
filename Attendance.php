<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'reg_no',
        'date',
        'status'
    ];

    protected $casts = [
        'date' => 'date'
    ];
}
