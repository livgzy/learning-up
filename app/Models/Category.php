<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = "tbl_kategori";
    protected $fillable = [
        "name",
        "slug",
        "description",
        "parent_id"
    ];

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }
    public function courses()
    {
    return $this->hasMany(Course::class, 'category_id');
    }
    public function coursesThroughChildren()
    {
        return $this->hasManyThrough(Course::class, Category::class, 'parent_id', 'category_id', 'id', 'id');
    }
    
}
