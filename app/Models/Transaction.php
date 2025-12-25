<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $guarded = [
        "id"
    ];
    public function methods()
    {
        return $this->belongsTo(PaymentMethod::class, 'method_id');
    }

    // Relasi one to many ke users
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function courses()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

}
