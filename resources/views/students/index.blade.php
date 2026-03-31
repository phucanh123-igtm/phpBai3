@extends('layouts.app')
@section('title', 'Danh Sách Sinh Viên')
@section('content')
<div class="page-header">
    <h1><i class="fas fa-users"></i> Sinh Viên</h1>
    <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm Sinh Viên</a>
</div>
<div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Mã SV</th><th>Tên</th><th>Email</th><th>Phone</th><th>Tín Chỉ</th><th>Hành Động</th></tr></thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td><strong>{{ $student->student_id }}</strong></td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td><span class="badge bg-info">{{ $student->enrollments->sum('course.credits') }} / 18</span></td>
                <td>
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('students.destroy', $student) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Xóa?')"><i class="fas fa-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
