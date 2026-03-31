<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalEnrollments = Student::with('enrollments')->get()->sum(function ($student) {
            return count($student->enrollments);
        });

        return view('dashboard', compact('totalStudents', 'totalCourses', 'totalEnrollments'));
    }
}
