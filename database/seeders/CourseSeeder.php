<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::create([
            'course_code' => 'CS101',
            'name' => 'Nhập môn Lập trình',
            'description' => 'Học cơ bản về lập trình với ngôn ngữ Python',
            'credits' => 3,
        ]);

        Course::create([
            'course_code' => 'CS102',
            'name' => 'Cấu trúc Dữ liệu',
            'description' => 'Học về các cấu trúc dữ liệu cơ bản và nâng cao',
            'credits' => 4,
        ]);

        Course::create([
            'course_code' => 'CS103',
            'name' => 'Lập trình Web',
            'description' => 'Phát triển ứng dụng web với HTML, CSS, JavaScript, PHP',
            'credits' => 4,
        ]);

        Course::create([
            'course_code' => 'CS104',
            'name' => 'Cơ sở Dữ liệu',
            'description' => 'Thiết kế và quản lý cơ sở dữ liệu SQL',
            'credits' => 3,
        ]);

        Course::create([
            'course_code' => 'CS105',
            'name' => 'Phân tích Thuật toán',
            'description' => 'Phân tích độ phức tạp và cải tiến thuật toán',
            'credits' => 3,
        ]);

        Course::create([
            'course_code' => 'CS106',
            'name' => 'Hệ điều hành',
            'description' => 'Tìm hiểu cách hoạt động của hệ điều hành',
            'credits' => 3,
        ]);

        Course::create([
            'course_code' => 'CS107',
            'name' => 'Mạng Máy tính',
            'description' => 'Kiến thức cơ bản về mạng máy tính và giao thức',
            'credits' => 3,
        ]);

        Course::create([
            'course_code' => 'CS108',
            'name' => 'Trí tuệ Nhân tạo',
            'description' => 'Giới thiệu về AI, Machine Learning và Deep Learning',
            'credits' => 4,
        ]);
    }
}
