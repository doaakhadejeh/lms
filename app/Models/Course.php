<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'image',
        'price',
        'status',
        'instructor_id',];


// المدرّس المسؤول عن الكورس
public function instructor()
{
    return $this->belongsTo(User::class, 'instructor_id');
}

// الطلاب المشتركين بالكورس
public function students()
{
    return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
}

public function categories()
{
    return $this->belongsToMany(Categorie::class, 'course_category', 'course_id', 'category_id');
}

public function lessons()
{
    return $this->hasMany(Lesson::class, 'course_id');
}


}
