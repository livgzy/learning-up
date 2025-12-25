<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class Course extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = [
        "category_id",
        "instructor_id",
        "course_img",
        "title",
        "price_id",
        "discount",
        "sub_title",
        "slug",
        "price",
        "description",
        "level",
        "language",
    ];
    // relasi one to many ke kategori
    public function category()
    {
    return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    // relasi one to many ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'instructor_id', 'id');
    }

    // relasi one to many ke requiremnet
    public function requirements()
    {
        return $this->hasMany(Requirement::class);
    }

    // relasi one to many ke content
    public function contents()
    {
        return $this->hasMany(Content::class);
    }

    // relasi many to many ke users
    public function students()
    {
        return $this->belongsToMany(User::class, 'course_user')->withTimestamps();
    }

    public function prices()
    {
        return $this->belongsTo(Price::class, 'price_id');
    }

    public function items()
    {
        return $this->hasMany(Transaction::class, 'course_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
}
