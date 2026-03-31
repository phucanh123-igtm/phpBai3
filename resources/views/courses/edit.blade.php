@extends('layouts.app')
@section('title', 'Sửa Môn Học')
@section('content')
<div class="page-header"><h1><i class="fas fa-edit"></i> Sửa Môn Học</h1></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('courses.update', $course) }}">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Mã Môn Học</label><input type="text" class="form-control @error('course_code') is-invalid @enderror" name="course_code" value="{{ $course->course_code }}" required>@error('course_code')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <div class="mb-3"><label class="form-label">Tên Môn Học</label><input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $course->name }}" required>@error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <div class="mb-3"><label class="form-label">Mô Tả</label><textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="3">{{ $course->description }}</textarea>@error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <div class="mb-3"><label class="form-label">Số Tín Chỉ</label><input type="number" class="form-control @error('credits') is-invalid @enderror" name="credits" value="{{ $course->credits }}" min="1" max="10" required>@error('credits')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cập Nhật</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
</form>
</div></div>
@endsection
