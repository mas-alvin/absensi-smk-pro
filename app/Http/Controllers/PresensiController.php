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

    /**
     * Display subject list table synced with gate attendance (Level 1).
     */
    public function mapel(): View
    {
        $courses = $this->getSubjectCourses();
        $stats = [
            'total_courses' => count($courses),
            'active_today' => 5,
            'avg_realization' => '73%',
            'teacher_tapped' => '100%',
        ];

        return view('presensi.mapel', compact('courses', 'stats'));
    }

    /**
     * Display 16-meeting matrix & attendance history for a selected subject (Level 2).
     */
    public function mapelShow(string $code): View
    {
        $courses = collect($this->getSubjectCourses());
        $course = $courses->firstWhere('code', $code) ?? $courses->first();
        $meetings = $this->getCourseMeetings($course['realized_tm'], $course['target_tm']);
        $roster = $this->getCourseRoster($course['class_name'], $meetings);

        return view('presensi.mapel-show', compact('course', 'meetings', 'roster'));
    }

    /**
     * Display single meeting attendance validation & gate-tap sync (Level 3).
     */
    public function mapelMeeting(string $code, int $meeting): View
    {
        $courses = collect($this->getSubjectCourses());
        $course = $courses->firstWhere('code', $code) ?? $courses->first();
        $meetingNumber = max(1, min($course['target_tm'], $meeting));
        $meetings = $this->getCourseMeetings($course['realized_tm'], $course['target_tm']);
        $meetingMeta = collect($meetings)->firstWhere('number', $meetingNumber) ?? $meetings[0];

        $teacherGateLog = [
            'name' => $course['teacher'],
            'nip' => $course['teacher_nip'],
            'campus' => $course['campus'],
            'gate' => $course['campus'] === 'Kampus Putri' ? 'Gerbang Utama Putri #01' : 'Gerbang Utama Putra #01',
            'tap_in' => '06:44:55 WIB',
            'status' => 'PRESENT',
        ];

        $students = [
            ['nis' => '20260101', 'name' => 'Randi Pratama', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Asrama', 'gate_tap_in' => '06:34:12', 'gate_name' => 'Gerbang Utama Putra', 'gate_status' => 'PRESENT', 'mapel_status' => 'PRESENT', 'note' => ''],
            ['nis' => '20260102', 'name' => 'Muhammad Ilham', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Anak Kos', 'gate_tap_in' => '07:09:20', 'gate_name' => 'Gerbang Utama Putra', 'gate_status' => 'LATE', 'mapel_status' => 'LATE', 'note' => 'Terlambat 24 menit di gerbang'],
            ['nis' => '20260103', 'name' => 'Ahmad Rizky Maulana', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Reguler', 'gate_tap_in' => '06:38:04', 'gate_name' => 'Gerbang Utama Putra', 'gate_status' => 'PRESENT', 'mapel_status' => 'PRESENT', 'note' => ''],
            ['nis' => '20260104', 'name' => 'Siti Nurhaliza', 'gender' => 'P', 'class_name' => $course['class_name'], 'residence_type' => 'Asrama', 'gate_tap_in' => '06:41:08', 'gate_name' => 'Gerbang Utama Putri', 'gate_status' => 'PRESENT', 'mapel_status' => 'PRESENT', 'note' => ''],
            ['nis' => '20260105', 'name' => 'Bagus Setiawan', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Reguler', 'gate_tap_in' => '-', 'gate_name' => 'E-Perizinan #IZN-091', 'gate_status' => 'SICK', 'mapel_status' => 'SICK', 'note' => 'Surat sakit disetujui piket'],
            ['nis' => '20260106', 'name' => 'Nur Aisyah Putri', 'gender' => 'P', 'class_name' => $course['class_name'], 'residence_type' => 'Reguler', 'gate_tap_in' => '06:28:40', 'gate_name' => 'Gerbang Utama Putri', 'gate_status' => 'PRESENT', 'mapel_status' => 'PRESENT', 'note' => ''],
            ['nis' => '20260107', 'name' => 'Fajar Maulana', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Anak Kos', 'gate_tap_in' => '-', 'gate_name' => 'Belum Tap Gerbang', 'gate_status' => 'UNCONFIRMED', 'mapel_status' => 'ABSENT', 'note' => ''],
            ['nis' => '20260108', 'name' => 'Hafidz Ramadhan', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Asrama', 'gate_tap_in' => '06:41:50', 'gate_name' => 'Gerbang Utama Putra', 'gate_status' => 'PRESENT', 'mapel_status' => 'PRESENT', 'note' => ''],
            ['nis' => '20260109', 'name' => 'Dimas Aditya Putra', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Reguler', 'gate_tap_in' => '-', 'gate_name' => 'Belum Tap Gerbang', 'gate_status' => 'UNCONFIRMED', 'mapel_status' => 'ABSENT', 'note' => ''],
            ['nis' => '20260110', 'name' => 'Naufal Hakim', 'gender' => 'L', 'class_name' => $course['class_name'], 'residence_type' => 'Anak Kos', 'gate_tap_in' => '06:30:11', 'gate_name' => 'Gerbang Utama Putra', 'gate_status' => 'PRESENT', 'mapel_status' => 'PRESENT', 'note' => ''],
        ];

        return view('presensi.mapel-meeting', compact('course', 'meetingNumber', 'meetingMeta', 'teacherGateLog', 'students'));
    }

    /**
     * Build static subject list dataset for SMK Presensi Mapel.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getSubjectCourses(): array
    {
        return [
            ['code' => 'MKB-RPL-01', 'name' => 'Pemrograman Berorientasi Objek', 'jp' => '4 JP', 'class_name' => 'XII RPL 1', 'room' => 'Lab RPL 1', 'major' => 'Rekayasa Perangkat Lunak', 'campus' => 'Kampus Putra', 'schedule_time' => 'Senin, 07:30 - 09:45 WIB', 'teacher' => 'Ahmad Fauzi, S.Kom', 'teacher_nip' => '198804152015051001', 'teacher_gate_status' => 'Sudah Tap (06:44)', 'target_tm' => 16, 'realized_tm' => 12, 'students_count' => 32],
            ['code' => 'MKB-RPL-02', 'name' => 'Pemrograman Web & Mobile', 'jp' => '6 JP', 'class_name' => 'XI RPL 1', 'room' => 'Lab RPL 2', 'major' => 'Rekayasa Perangkat Lunak', 'campus' => 'Kampus Putra', 'schedule_time' => 'Selasa, 07:30 - 10:30 WIB', 'teacher' => 'Siti Aminah, M.Kom', 'teacher_nip' => '199002112016032004', 'teacher_gate_status' => 'Sudah Tap (06:51)', 'target_tm' => 16, 'realized_tm' => 11, 'students_count' => 30],
            ['code' => 'MKB-TKJ-01', 'name' => 'Administrasi Infrastruktur Jaringan', 'jp' => '4 JP', 'class_name' => 'XI TKJ 2', 'room' => 'Lab Jaringan', 'major' => 'Teknik Komputer & Jaringan', 'campus' => 'Kampus Putra', 'schedule_time' => 'Rabu, 10:00 - 12:15 WIB', 'teacher' => 'Budi Santoso, S.T', 'teacher_nip' => '198508192014011002', 'teacher_gate_status' => 'Tugas Luar', 'target_tm' => 16, 'realized_tm' => 12, 'students_count' => 28],
            ['code' => 'MKB-TKJ-02', 'name' => 'Teknologi Layanan Jaringan', 'jp' => '4 JP', 'class_name' => 'XII TKJ 1', 'room' => 'Lab Cisco', 'major' => 'Teknik Komputer & Jaringan', 'campus' => 'Kampus Putra', 'schedule_time' => 'Kamis, 07:30 - 09:45 WIB', 'teacher' => 'Budi Santoso, S.T', 'teacher_nip' => '198508192014011002', 'teacher_gate_status' => 'Sudah Tap (06:48)', 'target_tm' => 16, 'realized_tm' => 10, 'students_count' => 29],
            ['code' => 'MKB-TB-01', 'name' => 'Pembuatan Busana Industri', 'jp' => '6 JP', 'class_name' => 'XI Tata Busana 1', 'room' => 'Workshop Jahit', 'major' => 'Tata Busana', 'campus' => 'Kampus Putri', 'schedule_time' => 'Selasa, 07:30 - 11:00 WIB', 'teacher' => 'Fatimah Zahra, M.Pd', 'teacher_nip' => '198905052015042001', 'teacher_gate_status' => 'Sudah Tap (06:39)', 'target_tm' => 16, 'realized_tm' => 13, 'students_count' => 26],
            ['code' => 'MKB-TB-02', 'name' => 'Desain Busana Digital', 'jp' => '4 JP', 'class_name' => 'X Tata Busana 1', 'room' => 'Studio Desain Putri', 'major' => 'Tata Busana', 'campus' => 'Kampus Putri', 'schedule_time' => 'Jumat, 08:00 - 10:15 WIB', 'teacher' => 'Nur Lailatul, S.Pd', 'teacher_nip' => '199207142018022003', 'teacher_gate_status' => 'Sudah Tap (07:12)', 'target_tm' => 16, 'realized_tm' => 9, 'students_count' => 27],
            ['code' => 'MKU-MTK-01', 'name' => 'Matematika Terapan Kejuruan', 'jp' => '3 JP', 'class_name' => 'X RPL 1', 'room' => 'Ruang Teori 03', 'major' => 'Muatan Umum', 'campus' => 'Kampus Putra', 'schedule_time' => 'Kamis, 13:00 - 14:45 WIB', 'teacher' => 'Agus Priyono, M.Si', 'teacher_nip' => '198611102013081001', 'teacher_gate_status' => 'Sudah Tap (06:40)', 'target_tm' => 16, 'realized_tm' => 12, 'students_count' => 31],
        ];
    }

    /**
     * Build 16-meeting schedule timeline metadata.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getCourseMeetings(int $realizedTm, int $targetTm): array
    {
        $dates = [
            '11 Sep', '18 Sep', '25 Sep', '02 Okt', '09 Okt', '16 Okt', '23 Okt', '30 Okt',
            '06 Nov', '13 Nov', '20 Nov', '27 Nov', '04 Des', '11 Des', '18 Des', '22 Des',
        ];
        $topics = [
            'Kontrak Belajar & Pengenalan Materi',
            'Struktur Dasar & Konsep Inti',
            'Praktikum Terbimbing Modul 1',
            'Studi Kasus Lapangan & Latihan',
            'Integrasi Komponen & Evaluasi',
            'Uji Praktik Mandiri Bagian A',
            'Review Materi Pra-PTS',
            'Penilaian Tengah Semester (PTS)',
            'Arsitektur Lanjutan & Optimasi',
            'Implementasi Proyek Mini',
            'Debugging & Validasi Sistem',
            'Sinkronisasi Data & Pengujian',
            'Presentasi Progres Proyek',
            'Simulasi Uji Kompetensi',
            'Finalisasi Portofolio Kejuruan',
            'Penilaian Akhir Semester (PAS)',
        ];

        $list = [];
        for ($i = 1; $i <= $targetTm; $i++) {
            $state = 'scheduled';
            if ($i < $realizedTm) {
                $state = 'done';
            } elseif ($i === $realizedTm) {
                $state = 'active';
            }

            $list[] = [
                'number' => $i,
                'short_date' => $dates[$i - 1] ?? 'TBA',
                'full_date' => ($dates[$i - 1] ?? 'TBA').' 2026',
                'topic' => $topics[$i - 1] ?? "Pertemuan ke-{$i}",
                'mode' => $i === 8 ? 'PTS' : ($i === 16 ? 'PAS' : 'Tatap Muka'),
                'state' => $state,
            ];
        }

        return $list;
    }

    /**
     * Build student attendance matrix across 16 meetings for Level 2.
     *
     * @param  array<int, array<string, mixed>>  $meetings
     * @return array<int, array<string, mixed>>
     */
    private function getCourseRoster(string $className, array $meetings): array
    {
        $baseStudents = [
            ['nis' => '20260101', 'name' => 'Randi Pratama', 'residence' => 'Asrama'],
            ['nis' => '20260102', 'name' => 'Muhammad Ilham', 'residence' => 'Anak Kos'],
            ['nis' => '20260103', 'name' => 'Ahmad Rizky Maulana', 'residence' => 'Reguler'],
            ['nis' => '20260104', 'name' => 'Siti Nurhaliza', 'residence' => 'Asrama'],
            ['nis' => '20260105', 'name' => 'Bagus Setiawan', 'residence' => 'Reguler'],
            ['nis' => '20260106', 'name' => 'Nur Aisyah Putri', 'residence' => 'Reguler'],
            ['nis' => '20260107', 'name' => 'Fajar Maulana', 'residence' => 'Anak Kos'],
            ['nis' => '20260108', 'name' => 'Hafidz Ramadhan', 'residence' => 'Asrama'],
        ];

        $roster = [];
        foreach ($baseStudents as $sIdx => $st) {
            $statuses = [];
            $hadir = 0;
            $izin = 0;
            $sakit = 0;
            $alpa = 0;

            foreach ($meetings as $m) {
                if ($m['state'] === 'scheduled') {
                    $statuses[$m['number']] = '-';

                    continue;
                }

                $code = 'H';
                if ($sIdx === 1 && in_array($m['number'], [3, 9], true)) {
                    $code = 'T';
                    $hadir++;
                } elseif ($sIdx === 4 && $m['number'] === count(array_filter($meetings, fn ($x) => $x['state'] !== 'scheduled'))) {
                    $code = 'S';
                    $sakit++;
                } elseif ($sIdx === 6 && in_array($m['number'], [5, 11], true)) {
                    $code = 'A';
                    $alpa++;
                } elseif ($sIdx === 6 && $m['state'] === 'active') {
                    $code = 'A';
                    $alpa++;
                } elseif ($sIdx === 2 && $m['number'] === 6) {
                    $code = 'I';
                    $izin++;
                } else {
                    $hadir++;
                }

                $statuses[$m['number']] = $code;
            }

            $totalHeld = max(1, $hadir + $izin + $sakit + $alpa);
            $roster[] = [
                'nis' => $st['nis'],
                'name' => $st['name'],
                'class_name' => $className,
                'residence' => $st['residence'],
                'statuses' => $statuses,
                'summary' => [
                    'hadir' => $hadir,
                    'izin' => $izin,
                    'sakit' => $sakit,
                    'alpa' => $alpa,
                    'percentage' => (int) round(($hadir / $totalHeld) * 100),
                ],
            ];
        }

        return $roster;
    }
}
