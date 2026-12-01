<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the real-time attendance dashboard overview.
     */
    public function index(): View
    {
        $stats = [
            'attendance_rate' => '96.4%',
            'present_on_time' => 482,
            'late_count' => 24,
            'excused_or_duty' => 18,
            'absent_or_unconfirmed' => 18,
            'total_students' => 542,
            'teachers_present' => 44,
            'teachers_total' => 48,
        ];

        $weeklyTrend = [
            ['day' => 'Senin', 'putra' => 96, 'putri' => 98],
            ['day' => 'Selasa', 'putra' => 94, 'putri' => 97],
            ['day' => 'Rabu', 'putra' => 97, 'putri' => 96],
            ['day' => 'Kamis', 'putra' => 95, 'putri' => 98],
            ['day' => 'Jumat', 'putra' => 92, 'putri' => 95],
            ['day' => 'Sabtu', 'putra' => 93, 'putri' => 96],
        ];

        $statusBreakdown = [
            ['label' => 'Hadir Tepat Waktu', 'value' => 482, 'percent' => 88.9, 'color' => '#059669'],
            ['label' => 'Terlambat (Late)', 'value' => 24, 'percent' => 4.4, 'color' => '#f59e0b'],
            ['label' => 'Izin & Tugas Luar', 'value' => 18, 'percent' => 3.3, 'color' => '#7c3aed'],
            ['label' => 'Belum Tap / Alpa', 'value' => 18, 'percent' => 3.4, 'color' => '#e11d48'],
        ];

        $liveEvents = [
            ['name' => 'Randi Pratama', 'meta' => 'XII RPL 1 • Kampus Putra', 'uid' => 'RF-8841209A', 'gate' => 'GATE-PUTRA-01 (IN)', 'time' => '06:34:12', 'status' => 'PRESENT'],
            ['name' => 'Siti Nurhaliza', 'meta' => 'XI Tata Busana 1 • Kampus Putri', 'uid' => 'RF-7731942C', 'gate' => 'GATE-PUTRI-01 (IN)', 'time' => '06:41:08', 'status' => 'PRESENT'],
            ['name' => 'Ahmad Fauzi, S.Kom', 'meta' => 'Guru Kejuruan RPL • Penugasan Putra', 'uid' => 'RF-1029384F', 'gate' => 'GATE-PUTRA-02 (IN)', 'time' => '06:44:55', 'status' => 'PRESENT'],
            ['name' => 'Muhammad Ilham', 'meta' => 'X TKJ 1 • Kampus Putra', 'uid' => 'RF-5520194B', 'gate' => 'GATE-PUTRA-01 (IN)', 'time' => '07:09:20', 'status' => 'LATE'],
            ['name' => 'Dewi Kartika Sari', 'meta' => 'XII Tata Busana 1 • Kampus Putri', 'uid' => 'RF-4401922E', 'gate' => 'DISPENSASI LOMBA LKS', 'time' => 'AUTO-RULE', 'status' => 'OFFICIAL_DUTY'],
        ];

        $devices = [
            ['code' => 'GATE-PUTRA-01', 'name' => 'Gerbang Utama Putra', 'type' => 'GATE_IN', 'campus' => 'Kampus Putra', 'status' => 'ACTIVE', 'last_seen' => '2 dtk lalu'],
            ['code' => 'GATE-PUTRA-02', 'name' => 'Gerbang Parkir Guru Putra', 'type' => 'MULTI_DIRECTION', 'campus' => 'Kampus Putra', 'status' => 'ACTIVE', 'last_seen' => '8 dtk lalu'],
            ['code' => 'GATE-PUTRI-01', 'name' => 'Gerbang Utama Putri', 'type' => 'GATE_IN', 'campus' => 'Kampus Putri', 'status' => 'ACTIVE', 'last_seen' => '4 dtk lalu'],
            ['code' => 'GATE-PUTRI-02', 'name' => 'Pintu Asrama & Pulang Putri', 'type' => 'GATE_OUT', 'campus' => 'Kampus Putri', 'status' => 'ACTIVE', 'last_seen' => '15 dtk lalu'],
        ];

        return view('dashboard', compact('stats', 'weeklyTrend', 'statusBreakdown', 'liveEvents', 'devices'));
    }
}
