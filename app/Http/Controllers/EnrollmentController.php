<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    const MAX_CREDITS = 18;

    /**
     * Display a listing of all enrollments.
     */
    public function index()
    {
        $enrollments = Enrollment::with('student', 'course')
            ->orderBy('enrolled_at', 'desc')
            ->get();
        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Show the form for creating a new enrollment.
     */
    public function create()
    {
        $students = Student::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();
        return view('enrollments.create', compact('students', 'courses'));
    }

    /**
     * Store a newly created enrollment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id'
        ]);

        $student = Student::findOrFail($validated['student_id']);
        $course = Course::findOrFail($validated['course_id']);

        // Check if already enrolled
        $alreadyEnrolled = Enrollment::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->exists();

        if ($alreadyEnrolled) {
            throw ValidationException::withMessages([
                'course_id' => 'Sinh viên đã đăng ký môn học này rồi!'
            ]);
        }

        // Check credit limit
        $currentCredits = $student->totalCredits();
        $newTotalCredits = $currentCredits + $course->credits;

        if ($newTotalCredits > self::MAX_CREDITS) {
            throw ValidationException::withMessages([
                'course_id' => "Vượt quá giới hạn {self::MAX_CREDITS} tín chỉ! Hiện tại: {$currentCredits}, thêm {$course->credits} sẽ là {$newTotalCredits}."
            ]);
        }

        Enrollment::create($validated);

        return redirect()->route('enrollments.index')
            ->with('success', 'Đăng ký môn học thành công!');
    }

    /**
     * Show student enrollment details with total credits.
     */
    public function studentEnrollments(Student $student)
    {
        $student->load('enrollments.course');
        $enrollments = $student->enrollments;
        $totalCredits = $student->totalCredits();
        $maxCredits = self::MAX_CREDITS;
        $availableCredits = $maxCredits - $totalCredits;

        return view('enrollments.student-enrollments', compact(
            'student',
            'enrollments',
            'totalCredits',
            'maxCredits',
            'availableCredits'
        ));
    }

    /**
     * Remove the specified enrollment from storage.
     */
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
            ->with('success', 'Hủy đăng ký môn học thành công!');
    }
}
