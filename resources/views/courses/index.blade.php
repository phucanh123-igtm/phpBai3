@extends('layouts.app')
@section('title', 'Danh Sách Môn Học')
@section('content')
<div class="page-header">
    <h1><i class="fas fa-book"></i> Môn Học</h1>
    <a href="{{ route('courses.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm Môn Học</a>
</div>
<div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Mã Môn</th><th>Tên Môn Học</th><th>Tín Chỉ</th><th>SV Đăng Ký</th><th>Hành Động</th></tr></thead>
        <tbody>
            @foreach($courses as $course)
            <tr>
                <td><strong>{{ $course->course_code }}</strong></td>
                <td>{{ $course->name }}</td>
                <td><span class="badge bg-success">{{ $course->credits }}</span></td>
                <td><span class="badge bg-info">{{ $course->enrollments_count }}</span></td>
                <td>
                    <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                    <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline;">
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
