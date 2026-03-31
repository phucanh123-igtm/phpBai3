<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index()
    {
        $students = Student::with('enrollments.course')->get();
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students|max:20',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students',
            'phone' => 'nullable|string|max:20'
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Sinh viên được thêm thành công!');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        $student->load('enrollments.course');
        $totalCredits = $student->totalCredits();
        return view('students.show', compact('student', 'totalCredits'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students,student_id,' . $student->id . '|max:20',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20'
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Sinh viên được cập nhật thành công!');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Sinh viên được xóa thành công!');
    }
}
