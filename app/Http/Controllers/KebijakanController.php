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

    /**
     * Display parent attendance notification queue (WhatsApp & future in-app Parent Messenger).
     */
    public function notifikasi(): View
    {
        $stats = [
            'sent_today' => 506,
            'present_alerts' => 468,
            'late_alerts' => 24,
            'absent_alerts' => 14,
        ];

        $logs = [
            [
                'id' => 'MSG-2026-101',
                'student_name' => 'Ahmad Rizky Maulana',
                'class_name' => 'XII RPL 1',
                'parent_name' => 'Bpk. Hendro Wijaya',
                'parent_contact' => '0812-3456-7890',
                'event_type' => 'PRESENT',
                'channel' => 'WhatsApp',
                'message_preview' => "[E-Al-Mujtama'] Assalamu'alaikum, ananda Ahmad Rizky Maulana tercatat HADIR tepat waktu di Gerbang Utama Putra pukul 06:38 WIB.",
                'sent_at' => '06:38:10 WIB',
                'status' => 'DELIVERED',
            ],
            [
                'id' => 'MSG-2026-102',
                'student_name' => 'Muhammad Ilham',
                'class_name' => 'XII RPL 1',
                'parent_name' => 'Ibu Siti Aminah',
                'parent_contact' => '0813-9988-7766',
                'event_type' => 'LATE',
                'channel' => 'WhatsApp',
                'message_preview' => "[E-Al-Mujtama'] Pemberitahuan: Ananda Muhammad Ilham tercatat TERLAMBAT masuk gerbang pada pukul 07:09 WIB (+24 menit dari batas 06:45 WIB).",
                'sent_at' => '07:09:24 WIB',
                'status' => 'READ',
            ],
            [
                'id' => 'MSG-2026-103',
                'student_name' => 'Fajar Maulana',
                'class_name' => 'XII RPL 1',
                'parent_name' => 'Bpk. Sutrisno',
                'parent_contact' => '0856-4411-2200',
                'event_type' => 'ABSENT',
                'channel' => 'Pesan Wali App',
                'message_preview' => "[E-Al-Mujtama'] Peringatan Cutoff: Ananda Fajar Maulana belum melakukan tap kehadiran hingga pukul 09:00 WIB (Status sementara: Alpa). Mohon konfirmasi wali.",
                'sent_at' => '09:00:05 WIB',
                'status' => 'QUEUED',
            ],
            [
                'id' => 'MSG-2026-104',
                'student_name' => 'Siti Nurhaliza',
                'class_name' => 'XI Tata Busana 1',
                'parent_name' => 'Ibu Kartini',
                'parent_contact' => '0812-7700-1122',
                'event_type' => 'PRESENT',
                'channel' => 'Pesan Wali App',
                'message_preview' => "[E-Al-Mujtama'] Ananda Siti Nurhaliza telah masuk Gerbang Utama Putri pukul 06:41 WIB.",
                'sent_at' => '06:41:12 WIB',
                'status' => 'READ',
            ],
            [
                'id' => 'MSG-2026-105',
                'student_name' => 'Bagus Setiawan',
                'class_name' => 'XI TKJ 2',
                'parent_name' => 'Bpk. Rahmatullah',
                'parent_contact' => '0819-3322-4455',
                'event_type' => 'SICK',
                'channel' => 'WhatsApp',
                'message_preview' => "[E-Al-Mujtama'] Izin Sakit ananda Bagus Setiawan telah disetujui oleh piket sekolah (#IZN-091).",
                'sent_at' => '07:35:00 WIB',
                'status' => 'DELIVERED',
            ],
            [
                'id' => 'MSG-2026-106',
                'student_name' => 'Hafidz Ramadhan',
                'class_name' => 'X RPL 1',
                'parent_name' => 'Ibu Nurul Huda',
                'parent_contact' => '0852-6677-8899',
                'event_type' => 'LATE',
                'channel' => 'WhatsApp',
                'message_preview' => "[E-Al-Mujtama'] Pemberitahuan: Ananda Hafidz Ramadhan tercatat TERLAMBAT masuk gerbang pada pukul 07:14 WIB.",
                'sent_at' => '07:14:06 WIB',
                'status' => 'DELIVERED',
            ],
        ];

        return view('kebijakan.notifikasi', compact('stats', 'logs'));
    }
}
