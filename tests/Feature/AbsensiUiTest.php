<?php

namespace Tests\Feature;

use Tests\TestCase;

class AbsensiUiTest extends TestCase
{
    public function test_dashboard_page_renders_with_kpis_and_charts(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Kehadiran');
        $response->assertSee('96.4%');
        $response->assertSee('GATE-PUTRA-01');
        $response->assertDontSee('Project: SMK Attendance 1.0');
        $response->assertDontSee('bg-gradient-to-tr');
    }

    public function test_student_and_teacher_attendance_pages_render(): void
    {
        $this->get('/siswa')
            ->assertStatus(200)
            ->assertSee('Presensi Siswa')
            ->assertSee('Randi Pratama')
            ->assertDontSee('student_daily_attendances');

        $this->get('/guru')
            ->assertStatus(200)
            ->assertSee('Presensi Guru')
            ->assertSee('Ahmad Fauzi, S.Kom')
            ->assertDontSee('teacher_assignment_attendances')
            ->assertDontSee('bg-gradient-to-tr');
    }

    public function test_rfid_gate_and_cards_pages_render(): void
    {
        $this->get('/rfid/gate')
            ->assertStatus(200)
            ->assertSee('Terminal Gate')
            ->assertSee('GATE-PUTRI-01');

        $this->get('/rfid/kartu')
            ->assertStatus(200)
            ->assertSee('Kartu Pintar RFID')
            ->assertSee('RF-8841209A');
    }

    public function test_permissions_rules_audit_integration_and_settings_pages_render(): void
    {
        $this->get('/perizinan')
            ->assertStatus(200)
            ->assertSee('E-Perizinan')
            ->assertSee('Delegasi Lomba LKS Provinsi');

        $this->get('/aturan')
            ->assertStatus(200)
            ->assertSee('Aturan')
            ->assertSee('RULE-SISWA-PUTRA');

        $this->get('/audit')
            ->assertStatus(200)
            ->assertSee('Audit Log');

        $this->get('/integrasi')
            ->assertStatus(200)
            ->assertSee('Sinkronisasi')
            ->assertSee('SMK Data Center');

        $this->get('/pengaturan')
            ->assertStatus(200)
            ->assertSee('Pengaturan');
    }

    public function test_shell_matches_unified_smk_pro_architecture(): void
    {
        $html = $this->get('/guru')->assertStatus(200)->getContent();

        preg_match('/<header\b[^>]*>(.*?)<\/header>/s', $html, $headerMatch);
        $this->assertNotEmpty($headerMatch);
        $this->assertStringContainsString('h-14', $headerMatch[0]);
        $this->assertStringContainsString('aria-label="Breadcrumb"', $headerMatch[0]);
        $this->assertStringNotContainsString('T.A. 2026/2027', $headerMatch[0]);
        $this->assertStringNotContainsString('min-w-[280px]', $headerMatch[0]);

        $togglePos = strpos($headerMatch[0], 'aria-label="Toggle Sidebar"');
        $crumbPos = strpos($headerMatch[0], 'aria-label="Breadcrumb"');
        $searchPos = strpos($headerMatch[0], 'aria-label="Pencarian Global"');
        $notifPos = strpos($headerMatch[0], 'aria-label="Notifikasi"');
        $this->assertNotFalse($togglePos);
        $this->assertNotFalse($crumbPos);
        $this->assertNotFalse($searchPos);
        $this->assertNotFalse($notifPos);
        $this->assertLessThan($crumbPos, $togglePos);
        $this->assertLessThan($searchPos, $crumbPos);
        $this->assertLessThan($notifPos, $searchPos);

        preg_match('/<nav aria-label="Breadcrumb".*?<\/nav>/s', $headerMatch[0], $navMatch);
        $this->assertNotEmpty($navMatch);
        $this->assertStringNotContainsString('Presensi Harian', $navMatch[0]);

        preg_match('/<main\b[^>]*>(.*?)<\/main>/s', $html, $mainMatch);
        $this->assertNotEmpty($mainMatch);
        $this->assertStringNotContainsString('aria-label="Breadcrumb"', $mainMatch[0]);
        $this->assertStringContainsString('max-w-[1440px]', $mainMatch[0]);
        $this->assertStringContainsString('w-[240px]', $html);
        $this->assertStringContainsString('bg-white border-r border-slate-200/90', $html);
    }

    public function test_all_table_pages_include_datatable_pagination(): void
    {
        foreach (['/siswa', '/guru', '/rfid/kartu', '/perizinan', '/aturan', '/audit'] as $page) {
            $response = $this->get($page);
            $response->assertStatus(200);
            $response->assertSee('Sebelumnya');
            $response->assertSee('Selanjutnya');
        }
    }

    public function test_submenu_pages_have_no_tabs(): void
    {
        foreach (['/rfid/gate', '/rfid/kartu'] as $url) {
            $html = $this->get($url)->assertStatus(200)->getContent();
            preg_match('/<main\b[^>]*>(.*?)<\/main>/s', $html, $mainMatch);
            $this->assertNotEmpty($mainMatch);
            $this->assertStringNotContainsString('border-b border-slate-200 flex items-center gap-1 overflow-x-auto', $mainMatch[0]);
        }
    }

    public function test_attendance_and_kos_modals_and_rules_render_cleanly(): void
    {
        $this->get('/siswa')
            ->assertStatus(200)
            ->assertSee('modal-verifikasi-siswa')
            ->assertSee('modal-absen-kos')
            ->assertSee('Anak Kos');

        $this->get('/guru')
            ->assertStatus(200)
            ->assertSee('modal-koreksi-guru');

        $this->get('/rfid/gate')
            ->assertStatus(200)
            ->assertSee('modal-device-gate');

        $this->get('/rfid/kartu')
            ->assertStatus(200)
            ->assertSee('modal-kartu-aksi');

        $this->get('/perizinan')
            ->assertStatus(200)
            ->assertSee('modal-approval-izin');

        $this->get('/aturan')
            ->assertStatus(200)
            ->assertSee('RULE-KOS-ASRAMA')
            ->assertSee('modal-aturan-jam');

        $this->get('/integrasi')
            ->assertStatus(200)
            ->assertSee('modal-sync-manual');
    }

    public function test_subject_attendance_journal_and_parent_notification_pages_render(): void
    {
        $this->get('/mapel')
            ->assertStatus(200)
            ->assertDontSee('Lainnya')
            ->assertSee('Daftar Mata Pelajaran &amp; Realisasi Pertemuan', false)
            ->assertSee('Buka Pertemuan Hari Ini')
            ->assertSee('MKB-RPL-01')
            ->assertSee('Pemrograman Berorientasi Objek')
            ->assertSee('Sebelumnya')
            ->assertSee('Selanjutnya');

        $this->get('/mapel/MKB-RPL-01')
            ->assertStatus(200)
            ->assertDontSee('Lainnya')
            ->assertSee('Matriks Kehadiran Siswa (16 Rencana Tatap Muka)')
            ->assertSee('Histori Tanggal Pertemuan')
            ->assertSee('/mapel/MKB-RPL-01/pertemuan/1')
            ->assertSee('/mapel/MKB-RPL-01/pertemuan/12')
            ->assertSee('P1')
            ->assertSee('P12');

        $this->get('/mapel/MKB-RPL-01/pertemuan/12')
            ->assertStatus(200)
            ->assertDontSee('Lainnya')
            ->assertSee('Pertemuan ke-12')
            ->assertSee('Guru Sudah Tap Gerbang')
            ->assertSee('Ambil Data Tap Gerbang Hari Ini')
            ->assertSee('data-kpi-present', false)
            ->assertSee('data-mapel-mobile', false)
            ->assertSee('OTOMATIS ALPA (BELUM TAP)')
            ->assertSee('Jurnal Pertemuan Mata Pelajaran')
            ->assertSee('Sebelumnya')
            ->assertSee('Selanjutnya');

        $this->get('/notifikasi-wali')
            ->assertStatus(200)
            ->assertDontSee('Lainnya')
            ->assertSee('Notifikasi Wali &amp; Pesan', false)
            ->assertSee('+ Kirim Notifikasi Batch')
            ->assertSee('WhatsApp Gateway Sekolah')
            ->assertSee('Aplikasi Pesan &amp; Portal Wali Murid', false)
            ->assertSee('modal-detail-pesan-wali')
            ->assertSee('modal-preview-app-wali')
            ->assertSee('modal-aturan-notifikasi')
            ->assertSee('Sebelumnya')
            ->assertSee('Selanjutnya');
    }
}
