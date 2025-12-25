<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requirement extends Model
{
    use HasFactory;
    protected $fillable = [
        'course_id',
        'requirement'
    ];
    public function courses()
    {
        return $this->belongsTo(Course::class, 'coure_id');
    }
}
