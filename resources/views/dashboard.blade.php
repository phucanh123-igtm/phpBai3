@extends('layouts.app')

@section('title', 'Trang Chủ')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase">Sinh Viên</h6>
                        <h2 class="mb-0">{{ $totalStudents }}</h2>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase">Môn Học</h6>
                        <h2 class="mb-0">{{ $totalCourses }}</h2>
                    </div>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title text-uppercase">Đăng Ký</h6>
                        <h2 class="mb-0">{{ $totalEnrollments }}</h2>
                    </div>
                    <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Hướng Dẫn</h5>
            </div>
            <div class="card-body">
                <p><strong>Chào mừng đến Hệ Thống Đăng Ký Môn Học!</strong></p>
                <p>Sử dụng menu bên trái để:</p>
                <ul>
                    <li><strong>Quản lý Sinh Viên:</strong> Thêm, sửa, xóa sinh viên</li>
                    <li><strong>Quản lý Môn Học:</strong> Thêm, sửa, xóa môn học (với số tín chỉ)</li>
                    <li><strong>Đăng Ký Môn:</strong> Giúp sinh viên đăng ký môn học</li>
                </ul>
                <p><strong>Quy tắc đăng ký:</strong></p>
                <ul>
                    <li>Tối đa 18 tín chỉ mỗi kỳ</li>
                    <li>Không được đăng ký trùng cùng một môn</li>
                    <li>Mỗi lần đăng ký sẽ kiểm tra tự động</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
