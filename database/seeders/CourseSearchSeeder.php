<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSearchSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['WEB-016', 'Web Modern Dasar', 'Praktik aksesibilitas dan struktur semantik untuk halaman web.', 325000, 24, '2027-02-14', 'open'],
            ['WEB-017', 'Web Performance', 'Teknik mengukur dan memperbaiki performa halaman web.', 400000, 20, '2027-02-18', 'open'],
            ['WEB-018', 'Web Security Dasar', 'Pengenalan validasi input, sesi, CSRF, dan keamanan aplikasi web.', 425000, 18, '2027-02-22', 'closed'],
            ['WEB-019', 'Web API Integration', 'Integrasi antarmuka web dengan layanan API menggunakan HTTP.', 450000, 22, '2027-02-26', 'open'],
            ['WEB-020', 'Web Design System', 'Komponen UI, konsistensi visual, dan dokumentasi design system.', 375000, 25, '2027-03-02', 'draft'],
            ['WEB-021', 'Web Testing Praktis', 'Pengujian fungsional aplikasi web dengan skenario yang terukur.', 425000, 20, '2027-03-06', 'open'],
        ];

        foreach ($courses as [$code, $name, $description, $fee, $quota, $startDate, $status]) {
            Course::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'description' => $description,
                    'fee' => $fee,
                    'quota' => $quota,
                    'start_date' => $startDate,
                    'status' => $status,
                ],
            );
        }
    }
}
