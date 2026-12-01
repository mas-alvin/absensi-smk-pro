<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SistemController extends Controller
{
    /**
     * Display immutable audit log for attendance revisions and approvals (attendance_audit_logs).
     */
    public function audit(): View
    {
        $logs = [
            ['timestamp' => '01 Des 2026 08:14:22', 'actor' => 'Ust. Mansur (Waka Kesiswaan)', 'entity_type' => 'PERMISSION', 'action' => 'APPROVE', 'before' => 'SUBMITTED', 'after' => 'APPROVED (#IZN-092)', 'reason' => 'Surat tugas Lomba LKS ditandatangani kepala sekolah'],
            ['timestamp' => '01 Des 2026 07:45:10', 'actor' => 'Petugas Piket Putra', 'entity_type' => 'DAILY_ATTENDANCE', 'action' => 'REVISE', 'before' => 'UNCONFIRMED', 'after' => 'SICK', 'reason' => 'Surat keterangan sakit diterima dari wali santri'],
            ['timestamp' => '30 Nov 2026 16:02:05', 'actor' => 'Admin Gate IT', 'entity_type' => 'DEVICE', 'action' => 'UPDATE', 'before' => 'MAINTENANCE', 'after' => 'ACTIVE', 'reason' => 'Penggantian adaptor reader GATE-PUTRI-02 selesai'],
            ['timestamp' => '30 Nov 2026 09:10:44', 'actor' => 'System Cutoff Worker', 'entity_type' => 'DAILY_ATTENDANCE', 'action' => 'FINALIZE', 'before' => 'UNCONFIRMED', 'after' => 'ABSENT', 'reason' => 'Melewati batas cutoff 09:00 WIB tanpa tap / izin'],
            ['timestamp' => '29 Nov 2026 11:20:18', 'actor' => 'Admin Kartu RFID', 'entity_type' => 'CARD', 'action' => 'BLOCK', 'before' => 'ACTIVE (RF-9910023D)', 'after' => 'LOST', 'reason' => 'Laporan kehilangan kartu oleh Bagus Setiawan'],
        ];

        return view('sistem.audit', compact('logs'));
    }

    /**
     * Display integration status with SMK Data Center & SMK Akademik.
     */
    public function integrasi(): View
    {
        $connections = [
            [
                'name' => 'SMK Data Center (SSO & Master Identitas)',
                'endpoint' => 'https://datacenter.almujtama.sch.id/api/v1',
                'sync_items' => 'OAuth2/OIDC SSO, Proyeksi Tabel people, Kampus, Penugasan Guru',
                'last_sync' => '01 Des 2026 11:15 WIB (598 akun tersinkron)',
                'latency' => '18 ms',
                'status' => 'CONNECTED',
            ],
            [
                'name' => 'SMK Akademik (Kurikulum & Rapor)',
                'endpoint' => 'https://akademik.almujtama.sch.id/api/v1',
                'sync_items' => 'Tarik Kalender Libur (Pull) • Suplai Batch Agregat S/I/A Rapor (Push/Pull)',
                'last_sync' => '01 Des 2026 06:00 WIB (Kalender Aktif)',
                'latency' => '24 ms',
                'status' => 'CONNECTED',
            ],
        ];

        return view('sistem.integrasi', compact('connections'));
    }

    /**
     * Display local configuration settings for SMK Absensi.
     */
    public function pengaturan(): View
    {
        return view('sistem.pengaturan');
    }
}
