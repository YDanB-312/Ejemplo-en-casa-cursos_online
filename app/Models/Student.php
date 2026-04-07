<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    public function studentCourses()
    {
        return $this->hasMany(StudentCourse::class);
    }

    public function studentActivities()
    {
        return $this->hasMany(StudentActivity::class);
    }
}
