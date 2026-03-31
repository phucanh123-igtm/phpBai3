@extends('layouts.app')
@section('title', 'Đăng Ký Môn Học')
@section('content')
<div class="page-header"><h1><i class="fas fa-clipboard-check"></i> Đăng Ký Môn Học</h1></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('enrollments.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Chọn Sinh Viên</label>
        <select class="form-select @error('student_id') is-invalid @enderror" name="student_id" required>
            <option value="">-- Chọn sinh viên --</option>
            @foreach($students as $student)
                @php 
                    $totalCredits = $student->enrollments->sum('course.credits');
                    $availableCredits = 18 - $totalCredits;
                @endphp
                <option value="{{ $student->id }}">{{ $student->name }} ({{ $totalCredits }}/18 tín chỉ - còn {{ $availableCredits }})</option>
            @endforeach
        </select>
        @error('student_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Chọn Môn Học</label>
        <select class="form-select @error('course_id') is-invalid @enderror" name="course_id" required>
            <option value="">-- Chọn môn học --</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->credits }} tín chỉ)</option>
            @endforeach
        </select>
        <@error('course_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Đăng Ký</button>
    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
</form>
</div></div>
@endsection
