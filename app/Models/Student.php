<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'name', 'email', 'phone'];

    /**
     * Get enrollments for this student
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get courses for this student
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }

    /**
     * Calculate total credits for this student
     */
    public function getTotalCreditsAttribute(): int
    {
        return $this->courses()->sum('credits');
    }

    /**
     * Get total credits via enrollments relationship
     */
    public function totalCredits()
    {
        return $this->enrollments()
            ->with('course')
            ->get()
            ->sum(function ($enrollment) {
                return $enrollment->course->credits;
            });
    }
}
