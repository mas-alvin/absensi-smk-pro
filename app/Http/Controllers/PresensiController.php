<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PresensiController extends Controller
{
    /**
     * Display student daily attendance summary (student_daily_attendances).
     */
    public function siswa(): View
    {
        $stats = [
            'present' => 482,
            'late' => 24,
            'excused' => 18,
            'absent' => 18,
        ];

        $records = [
            ['nis' => '20260101', 'name' => 'Randi Pratama', 'class_name' => 'XII RPL 1', 'campus' => 'Kampus Putra', 'residence_type' => 'Asrama', 'residence_detail' => 'Asrama Al-Ghazali K.04', 'rfid_uid' => 'RF-8841209A', 'tap_in' => '06:34:12', 'tap_out' => '15:18:04', 'status' => 'PRESENT', 'verification' => 'Terverifikasi Otomatis'],
            ['nis' => '20260102', 'name' => 'Muhammad Ilham', 'class_name' => 'X TKJ 1', 'campus' => 'Kampus Putra', 'residence_type' => 'Anak Kos', 'residence_detail' => 'Kos Putra Mandiri #03', 'rfid_uid' => 'RF-5520194B', 'tap_in' => '07:09:20', 'tap_out' => '-', 'status' => 'LATE', 'verification' => 'Menunggu Tap Pulang'],
            ['nis' => '20260103', 'name' => 'Siti Nurhaliza', 'class_name' => 'XI Tata Busana 1', 'campus' => 'Kampus Putri', 'residence_type' => 'Asrama', 'residence_detail' => 'Asrama Khadijah K.02', 'rfid_uid' => 'RF-7731942C', 'tap_in' => '06:41:08', 'tap_out' => '15:05:11', 'status' => 'PRESENT', 'verification' => 'Terverifikasi Otomatis'],
            ['nis' => '20260104', 'name' => 'Dewi Kartika Sari', 'class_name' => 'XII Tata Busana 1', 'campus' => 'Kampus Putri', 'residence_type' => 'Anak Kos', 'residence_detail' => 'Kos Putri Melati #08', 'rfid_uid' => 'RF-4401922E', 'tap_in' => '-', 'tap_out' => '-', 'status' => 'OFFICIAL_DUTY', 'verification' => 'Auto-Rule Izin #IZN-092'],
            ['nis' => '20260105', 'name' => 'Bagus Setiawan', 'class_name' => 'XI TKJ 2', 'campus' => 'Kampus Putra', 'residence_type' => 'Reguler', 'residence_detail' => 'Rumah (Pamekasan)', 'rfid_uid' => 'RF-9910023D', 'tap_in' => '-', 'tap_out' => '-', 'status' => 'SICK', 'verification' => 'Surat Dokter #IZN-091'],
            ['nis' => '20260106', 'name' => 'Nur Aisyah Putri', 'class_name' => 'X Tata Busana 1', 'campus' => 'Kampus Putri', 'residence_type' => 'Reguler', 'residence_detail' => 'Rumah (Larangan)', 'rfid_uid' => 'RF-6601921A', 'tap_in' => '06:28:40', 'tap_out' => '15:10:22', 'status' => 'PRESENT', 'verification' => 'Terverifikasi Otomatis'],
            ['nis' => '20260107', 'name' => 'Fajar Maulana', 'class_name' => 'XI RPL 1', 'campus' => 'Kampus Putra', 'residence_type' => 'Anak Kos', 'residence_detail' => 'Kos Putra Barokah #05', 'rfid_uid' => 'RF-3109821F', 'tap_in' => '-', 'tap_out' => '-', 'status' => 'UNCONFIRMED', 'verification' => 'Cutoff Jam 09:00 WIB'],
            ['nis' => '20260108', 'name' => 'Hafidz Ramadhan', 'class_name' => 'X RPL 1', 'campus' => 'Kampus Putra', 'residence_type' => 'Asrama', 'residence_detail' => 'Asrama Ibnu Sina K.01', 'rfid_uid' => 'RF-2290184C', 'tap_in' => '07:14:02', 'tap_out' => '-', 'status' => 'LATE', 'verification' => 'Perlu Review Piket'],
        ];

        $dormResidents = [
            ['nis' => '20260102', 'name' => 'Muhammad Ilham', 'class' => 'X TKJ 1', 'type' => 'Anak Kos', 'location' => 'Kos Putra Mandiri #03', 'curator' => 'Bapak Hendra', 'status' => 'LATE'],
            ['nis' => '20260107', 'name' => 'Fajar Maulana', 'class' => 'XI RPL 1', 'type' => 'Anak Kos', 'location' => 'Kos Putra Barokah #05', 'curator' => 'Ibu Rahma', 'status' => 'LEAVE'],
            ['nis' => '20260101', 'name' => 'Randi Pratama', 'class' => 'XII RPL 1', 'type' => 'Asrama', 'location' => 'Asrama Al-Ghazali K.04', 'curator' => 'Ust. Fikri', 'status' => 'PRESENT'],
            ['nis' => '20260108', 'name' => 'Hafidz Ramadhan', 'class' => 'X RPL 1', 'type' => 'Asrama', 'location' => 'Asrama Ibnu Sina K.01', 'curator' => 'Ust. Fikri', 'status' => 'PRESENT'],
            ['nis' => '20260103', 'name' => 'Siti Nurhaliza', 'class' => 'XI TB 1', 'type' => 'Asrama', 'location' => 'Asrama Khadijah K.02', 'curator' => 'Ustadzah Aminah', 'status' => 'PRESENT'],
            ['nis' => '20260104', 'name' => 'Dewi Kartika Sari', 'class' => 'XII TB 1', 'type' => 'Anak Kos', 'location' => 'Kos Putri Melati #08', 'curator' => 'Ibu Dewi', 'status' => 'LEAVE'],
        ];

        return view('presensi.siswa', compact('stats', 'records', 'dormResidents'));
    }

    /**
     * Display multi-campus teacher & staff assignment attendance (teacher_assignment_attendances).
     */
    public function guru(): View
    {
        $stats = [
            'total_assignments' => 54,
            'present' => 47,
            'unconfirmed' => 4,
            'official_duty' => 3,
        ];

        $records = [
            ['name' => 'Ahmad Fauzi, S.Kom', 'position' => 'Guru Kejuruan RPL', 'assignment_code' => 'ASG-PTR-01', 'campus' => 'Kampus Putra', 'schedule_window' => '07:00 - 15:00', 'tap_in' => '06:44:55', 'tap_out' => '15:12:10', 'status' => 'PRESENT'],
            ['name' => 'Ahmad Fauzi, S.Kom', 'position' => 'Guru Tamu Multimedia', 'assignment_code' => 'ASG-PRI-14', 'campus' => 'Kampus Putri', 'schedule_window' => '13:00 - 16:00', 'tap_in' => '-', 'tap_out' => '-', 'status' => 'UNCONFIRMED'],
            ['name' => 'Siti Aminah, M.Kom', 'position' => 'Wali Kelas XI RPL 1', 'assignment_code' => 'ASG-PTR-08', 'campus' => 'Kampus Putra', 'schedule_window' => '07:00 - 14:30', 'tap_in' => '06:51:12', 'tap_out' => '14:40:00', 'status' => 'PRESENT'],
            ['name' => 'Budi Santoso, S.T', 'position' => 'Kepala Lab TKJ', 'assignment_code' => 'ASG-PTR-11', 'campus' => 'Kampus Putra', 'schedule_window' => '07:00 - 15:00', 'tap_in' => '-', 'tap_out' => '-', 'status' => 'OFFICIAL_DUTY'],
            ['name' => 'Nur Lailatul, S.Pd', 'position' => 'Wali Kelas X TB 1', 'assignment_code' => 'ASG-PRI-03', 'campus' => 'Kampus Putri', 'schedule_window' => '07:00 - 14:30', 'tap_in' => '07:12:41', 'tap_out' => '-', 'status' => 'LATE'],
            ['name' => 'Fatimah Zahra, M.Pd', 'position' => 'Koordinator Kurikulum Putri', 'assignment_code' => 'ASG-PRI-02', 'campus' => 'Kampus Putri', 'schedule_window' => '07:00 - 15:00', 'tap_in' => '06:39:05', 'tap_out' => '15:05:30', 'status' => 'PRESENT'],
        ];

        return view('presensi.guru', compact('stats', 'records'));
    }
}
