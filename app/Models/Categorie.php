<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
    ];


    public function courses()
{
    return $this->belongsToMany(Course::class, 'course_category',  'category_id','course_id',);
}
}
