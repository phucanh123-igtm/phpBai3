<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::create([
            'student_id' => 'SV001',
            'name' => 'Nguyễn Văn A',
            'email' => 'vana@example.com',
            'phone' => '0901234567',
        ]);

        Student::create([
            'student_id' => 'SV002',
            'name' => 'Trần Thị B',
            'email' => 'thib@example.com',
            'phone' => '0902345678',
        ]);

        Student::create([
            'student_id' => 'SV003',
            'name' => 'Phạm Văn C',
            'email' => 'vanc@example.com',
            'phone' => '0903456789',
        ]);

        Student::create([
            'student_id' => 'SV004',
            'name' => 'Hoàng Thị D',
            'email' => 'thid@example.com',
            'phone' => '0904567890',
        ]);

        Student::create([
            'student_id' => 'SV005',
            'name' => 'Đặng Văn E',
            'email' => 'vane@example.com',
            'phone' => '0905678901',
        ]);
    }
}
