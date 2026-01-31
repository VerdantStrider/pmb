<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exam extends Model
{
    use HasFactory;

    // Has Factory

    protected $fillable =
    [
        'title',
        'description',
        'duration',
    ];
}
