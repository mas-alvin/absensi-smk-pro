<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class RfidController extends Controller
{
    /**
     * Display gate terminals and real-time RFID tap stream.
     */
    public function gate(): View
    {
        $devices = [
            ['code' => 'GATE-PUTRA-01', 'name' => 'Gerbang Utama Putra', 'campus' => 'Kampus Putra', 'type' => 'GATE_IN', 'ip' => '192.168.10.11', 'taps_today' => 308, 'status' => 'ACTIVE', 'last_seen' => '2 detik lalu'],
            ['code' => 'GATE-PUTRA-02', 'name' => 'Gerbang Parkir Guru Putra', 'campus' => 'Kampus Putra', 'type' => 'MULTI_DIRECTION', 'ip' => '192.168.10.12', 'taps_today' => 42, 'status' => 'ACTIVE', 'last_seen' => '8 detik lalu'],
            ['code' => 'GATE-PUTRI-01', 'name' => 'Gerbang Utama Putri', 'campus' => 'Kampus Putri', 'type' => 'GATE_IN', 'ip' => '192.168.20.11', 'taps_today' => 228, 'status' => 'ACTIVE', 'last_seen' => '4 detik lalu'],
            ['code' => 'GATE-PUTRI-02', 'name' => 'Pintu Asrama & Pulang Putri', 'campus' => 'Kampus Putri', 'type' => 'GATE_OUT', 'ip' => '192.168.20.12', 'taps_today' => 195, 'status' => 'ACTIVE', 'last_seen' => '15 detik lalu'],
        ];

        $recentEvents = [
            ['name' => 'Randi Pratama', 'role' => 'XII RPL 1', 'uid' => 'RF-8841209A', 'gate' => 'GATE-PUTRA-01 (IN)', 'time' => '06:34:12', 'validation' => 'VALID', 'badge' => 'Hadir Tepat Waktu'],
            ['name' => 'Siti Nurhaliza', 'role' => 'XI Tata Busana 1', 'uid' => 'RF-7731942C', 'gate' => 'GATE-PUTRI-01 (IN)', 'time' => '06:41:08', 'validation' => 'VALID', 'badge' => 'Hadir Tepat Waktu'],
            ['name' => 'Muhammad Ilham', 'role' => 'X TKJ 1', 'uid' => 'RF-5520194B', 'gate' => 'GATE-PUTRA-01 (IN)', 'time' => '07:09:20', 'validation' => 'VALID', 'badge' => 'Terlambat 9 mnt'],
            ['name' => 'Muhammad Ilham', 'role' => 'X TKJ 1', 'uid' => 'RF-5520194B', 'gate' => 'GATE-PUTRA-01 (IN)', 'time' => '07:09:23', 'validation' => 'REJECTED', 'badge' => 'Debounce 15s (Duplikat)'],
            ['name' => 'Ahmad Fauzi, S.Kom', 'role' => 'Guru Kejuruan RPL', 'uid' => 'RF-1029384F', 'gate' => 'GATE-PUTRA-02 (IN)', 'time' => '06:44:55', 'validation' => 'VALID', 'badge' => 'Penugasan Putra'],
        ];

        return view('rfid.gate', compact('devices', 'recentEvents'));
    }

    /**
     * Display registered RFID cards and person projection (attendance_cards).
     */
    public function kartu(): View
    {
        $stats = [
            'total_cards' => 618,
            'active_cards' => 598,
            'lost_or_blocked' => 14,
            'coverage' => '99.2%',
        ];

        $cards = [
            ['uid' => 'RF-8841209A', 'owner_name' => 'Randi Pratama', 'person_number' => 'NIS 20260101', 'person_type' => 'STUDENT', 'campus' => 'Kampus Putra', 'issued_at' => '14 Jul 2026', 'status' => 'ACTIVE'],
            ['uid' => 'RF-7731942C', 'owner_name' => 'Siti Nurhaliza', 'person_number' => 'NIS 20260103', 'person_type' => 'STUDENT', 'campus' => 'Kampus Putri', 'issued_at' => '14 Jul 2026', 'status' => 'ACTIVE'],
            ['uid' => 'RF-1029384F', 'owner_name' => 'Ahmad Fauzi, S.Kom', 'person_number' => 'NIP 1989041201', 'person_type' => 'TEACHER', 'campus' => 'Kampus Putra', 'issued_at' => '02 Jan 2026', 'status' => 'ACTIVE'],
            ['uid' => 'RF-5520194B', 'owner_name' => 'Muhammad Ilham', 'person_number' => 'NIS 20260102', 'person_type' => 'STUDENT', 'campus' => 'Kampus Putra', 'issued_at' => '14 Jul 2026', 'status' => 'ACTIVE'],
            ['uid' => 'RF-9910023D', 'owner_name' => 'Bagus Setiawan', 'person_number' => 'NIS 20260105', 'person_type' => 'STUDENT', 'campus' => 'Kampus Putra', 'issued_at' => '10 Jul 2026', 'status' => 'LOST'],
            ['uid' => 'RF-3318821K', 'owner_name' => 'Nur Lailatul, S.Pd', 'person_number' => 'NIP 1992081503', 'person_type' => 'TEACHER', 'campus' => 'Kampus Putri', 'issued_at' => '05 Jan 2026', 'status' => 'ACTIVE'],
            ['uid' => 'RF-2201988Z', 'owner_name' => 'Hendra Kusuma', 'person_number' => 'STF 20240012', 'person_type' => 'STAFF', 'campus' => 'Kampus Putra', 'issued_at' => '01 Mar 2026', 'status' => 'BLOCKED'],
        ];

        return view('rfid.kartu', compact('stats', 'cards'));
    }
}
