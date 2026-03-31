<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['course_code', 'name', 'description', 'credits'];

    /**
     * Get enrollments for this course
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get students enrolled in this course
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    /**
     * Get number of students enrolled
     */
    public function getEnrolledCountAttribute(): int
    {
        return $this->enrollments()->count();
    }
}
