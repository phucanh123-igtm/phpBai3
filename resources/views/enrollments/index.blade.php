@extends('layouts.app')
@section('title', 'Danh Sách Đăng Ký Môn')
@section('content')
<div class="page-header">
    <h1><i class="fas fa-clipboard-list"></i> Đăng Ký Môn</h1>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Thêm Đăng Ký</a>
</div>
<div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Sinh Viên</th><th>Môn Học</th><th>Tín Chỉ</th><th>Hành Động</th></tr></thead>
        <tbody>
            @foreach($enrollments as $enrollment)
            <tr>
                <td><strong>{{ $enrollment->student->name }}</strong></td>
                <td>{{ $enrollment->course->name }}</td>
                <td><span class="badge bg-success">{{ $enrollment->course->credits }}</span></td>
                <td>
                    <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hủy đăng ký?')"><i class="fas fa-trash"></i> Hủy</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
