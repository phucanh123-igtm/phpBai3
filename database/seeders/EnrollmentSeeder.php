<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // SV001 - Nguyễn Văn A: 3 + 4 + 3 = 10 credits
        Enrollment::create([
            'student_id' => 1,
            'course_id' => 1, // CS101 - 3 credits
        ]);
        Enrollment::create([
            'student_id' => 1,
            'course_id' => 2, // CS102 - 4 credits
        ]);
        Enrollment::create([
            'student_id' => 1,
            'course_id' => 4, // CS104 - 3 credits
        ]);

        // SV002 - Trần Thị B: 4 + 3 + 4 = 11 credits
        Enrollment::create([
            'student_id' => 2,
            'course_id' => 2, // CS102 - 4 credits
        ]);
        Enrollment::create([
            'student_id' => 2,
            'course_id' => 5, // CS105 - 3 credits
        ]);
        Enrollment::create([
            'student_id' => 2,
            'course_id' => 3, // CS103 - 4 credits
        ]);

        // SV003 - Phạm Văn C: 3 + 3 + 3 = 9 credits
        Enrollment::create([
            'student_id' => 3,
            'course_id' => 1, // CS101 - 3 credits
        ]);
        Enrollment::create([
            'student_id' => 3,
            'course_id' => 6, // CS106 - 3 credits
        ]);
        Enrollment::create([
            'student_id' => 3,
            'course_id' => 7, // CS107 - 3 credits
        ]);

        // SV004 - Hoàng Thị D: 4 + 4 + 4 = 12 credits
        Enrollment::create([
            'student_id' => 4,
            'course_id' => 3, // CS103 - 4 credits
        ]);
        Enrollment::create([
            'student_id' => 4,
            'course_id' => 8, // CS108 - 4 credits
        ]);
        Enrollment::create([
            'student_id' => 4,
            'course_id' => 2, // CS102 - 4 credits
        ]);

        // SV005 - Đặng Văn E: 3 + 3 + 4 = 10 credits
        Enrollment::create([
            'student_id' => 5,
            'course_id' => 4, // CS104 - 3 credits
        ]);
        Enrollment::create([
            'student_id' => 5,
            'course_id' => 5, // CS105 - 3 credits
        ]);
        Enrollment::create([
            'student_id' => 5,
            'course_id' => 8, // CS108 - 4 credits
        ]);
    }
}
