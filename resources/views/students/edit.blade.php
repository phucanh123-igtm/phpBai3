@extends('layouts.app')
@section('title', 'Sửa Sinh Viên')
@section('content')
<div class="page-header"><h1><i class="fas fa-user-edit"></i> Sửa Sinh Viên</h1></div>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('students.update', $student) }}">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Mã Sinh Viên</label><input type="text" class="form-control @error('student_id') is-invalid @enderror" name="student_id" value="{{ $student->student_id }}" required>@error('student_id')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <div class="mb-3"><label class="form-label">Tên Sinh Viên</label><input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ $student->name }}" required>@error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $student->email }}" required>@error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <div class="mb-3"><label class="form-label">Phone</label><input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ $student->phone }}">@error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror</div>
    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Cập Nhật</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Hủy</a>
</form>
</div></div>
@endsection
