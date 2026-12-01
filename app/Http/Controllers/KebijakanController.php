<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class KebijakanController extends Controller
{
    /**
     * Display attendance permissions and external duty approvals (attendance_permissions).
     */
    public function izin(): View
    {
        $stats = [
            'pending' => 3,
            'approved_month' => 42,
            'official_duty' => 11,
            'auto_excused' => '100%',
        ];

        $permissions = [
            ['person_name' => 'Dewi Kartika Sari', 'person_role' => 'XII Tata Busana 1', 'campus' => 'Kampus Putri', 'title' => 'Delegasi Lomba LKS Provinsi', 'permission_type' => 'COMPETITION', 'date_range' => '30 Nov - 02 Des 2026', 'effect' => 'EXCUSE_GATE', 'status' => 'APPROVED'],
            ['person_name' => 'Budi Santoso, S.T', 'person_role' => 'Guru Kejuruan TKJ', 'campus' => 'Kampus Putra', 'title' => 'Piket Pendampingan Uji Industri', 'permission_type' => 'OFFICIAL_DUTY', 'date_range' => '01 Des 2026', 'effect' => 'EXCUSE_ASSIGNMENT', 'status' => 'APPROVED'],
            ['person_name' => 'Bagus Setiawan', 'person_role' => 'XI TKJ 2', 'campus' => 'Kampus Putra', 'title' => 'Rawat Jalan / Surat Dokter', 'permission_type' => 'SICK', 'date_range' => '01 Des 2026', 'effect' => 'REPLACE_ATTENDANCE', 'status' => 'APPROVED'],
            ['person_name' => 'Fajar Maulana', 'person_role' => 'XI RPL 1', 'campus' => 'Kampus Putra', 'title' => 'Izin Keperluan Keluarga Mendesak', 'permission_type' => 'LEAVE', 'date_range' => '01 - 02 Des 2026', 'effect' => 'EXCUSE_GATE', 'status' => 'SUBMITTED'],
            ['person_name' => 'Ahmad Fauzi, S.Kom', 'person_role' => 'Guru Produktif RPL', 'campus' => 'Kampus Putri', 'title' => 'Bebas Tugas Putri (Bentrok Rapat Putra)', 'permission_type' => 'DISPENSATION', 'date_range' => '01 Des 2026 (13:00-16:00)', 'effect' => 'EXCUSE_ASSIGNMENT', 'status' => 'SUBMITTED'],
            ['person_name' => 'Aisyah Rahma', 'person_role' => 'X Tata Busana 1', 'campus' => 'Kampus Putri', 'title' => 'Kunjungan Industri Garmen', 'permission_type' => 'DUTY_OUTSIDE', 'date_range' => '03 Des 2026', 'effect' => 'EXCUSE_GATE', 'status' => 'SUBMITTED'],
        ];

        return view('kebijakan.izin', compact('stats', 'permissions'));
    }

    /**
     * Display attendance rules and cutoff schedules (attendance_rules).
     */
    public function aturan(): View
    {
        $rules = [
            ['code' => 'RULE-SISWA-PUTRA', 'target' => 'Siswa Reguler • Kampus Putra', 'late_after' => '06:45 WIB', 'grace' => '10 Menit', 'absent_after' => '09:00 WIB', 'checkout' => 'Wajib Tap Pulang', 'status' => 'ACTIVE'],
            ['code' => 'RULE-SISWA-PUTRI', 'target' => 'Siswa Reguler • Kampus Putri', 'late_after' => '06:45 WIB', 'grace' => '10 Menit', 'absent_after' => '09:00 WIB', 'checkout' => 'Wajib Tap Pulang', 'status' => 'ACTIVE'],
            ['code' => 'RULE-KOS-ASRAMA', 'target' => 'Anak Kos & Asrama (Jam Malam)', 'late_after' => '21:00 WIB', 'grace' => '15 Menit', 'absent_after' => '22:00 WIB', 'checkout' => 'Tap Gerbang Asrama/Kos', 'status' => 'ACTIVE'],
            ['code' => 'RULE-GURU-ALL', 'target' => 'Guru & Pengajar (Per Penugasan)', 'late_after' => '07:00 WIB', 'grace' => '15 Menit', 'absent_after' => '10:00 WIB', 'checkout' => 'Wajib Tap Pulang', 'status' => 'ACTIVE'],
            ['code' => 'RULE-STAF-OPS', 'target' => 'Staf & Karyawan TU', 'late_after' => '07:30 WIB', 'grace' => '10 Menit', 'absent_after' => '10:30 WIB', 'checkout' => 'Wajib Tap Pulang', 'status' => 'ACTIVE'],
        ];

        $holidays = [
            ['date' => '25 Des 2026', 'title' => 'Hari Libur Nasional & Cuti Bersama', 'source' => 'Sync SMK Akademik', 'effect' => 'Evaluasi Alpa Dinonaktifkan'],
            ['date' => '14 - 19 Des 2026', 'title' => 'Penilaian Akhir Semester (PAS) Ganjil', 'source' => 'Sync SMK Akademik', 'effect' => 'Batas Jam Pulang 12:00 WIB'],
        ];

        return view('kebijakan.aturan', compact('rules', 'holidays'));
    }
}
