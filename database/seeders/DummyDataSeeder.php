<?php

namespace Database\Seeders;

use App\Models\Anggaran;
use App\Models\AuditLog;
use App\Models\Campaign;
use App\Models\DokumentasiKegiatan;
use App\Models\Feedback;
use App\Models\KpiParameter;
use App\Models\MatrikIklanHarian;
use App\Models\SaluranPromosi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin_promosi')->first();
        $direktur = User::where('username', 'direktur')->first();
        $wadir = User::where('username', 'wakil_direktur')->first();
        $keuangan = User::where('username', 'divisi_keuangan')->first();

        $saluran = [
            'Meta Ads', 'Google Ads', 'TikTok Ads',
            'YouTube Ads', 'LinkedIn Ads', 'SMS Blast',
        ];
        $saluranIds = [];
        foreach ($saluran as $nama) {
            $s = SaluranPromosi::where('nama_saluran', 'like', '%'.$nama.'%')->first();
            if ($s) {
                $saluranIds[] = $s->id;
            }
        }

        $campaigns = $this->createCampaigns($admin);
        $this->createAnggarans($campaigns, $admin, $keuangan);
        $this->createKpiParameters($campaigns, $admin);
        $this->createMatrikIklan($campaigns, $saluranIds, $admin);
        $this->createDokumentasi($campaigns, $admin);
        $this->createFeedbacks($campaigns, $admin, $direktur, $wadir);
        $this->createAuditLogs($admin, $direktur);
    }

    private function createCampaigns(User $admin): array
    {
        $data = [
            [
                'nama_campaign' => 'Promo Ramadan 2026',
                'jenis_campaign' => 'Online',
                'status' => 'Aktif',
                'periode_mulai' => '2026-01-15',
                'periode_selesai' => '2026-03-30',
                'target_kpi_awal' => 85.00,
                'alokasi_anggaran_awal' => 500_000_000,
                'deskripsi' => 'Kampanye digital menyambut bulan Ramadan dengan diskon besar-besaran di semua kanal online.',
            ],
            [
                'nama_campaign' => 'Launching Produk X',
                'jenis_campaign' => 'Hybrid',
                'status' => 'Aktif',
                'periode_mulai' => '2026-02-01',
                'periode_selesai' => '2026-04-30',
                'target_kpi_awal' => 90.00,
                'alokasi_anggaran_awal' => 750_000_000,
                'deskripsi' => 'Peluncuran produk baru X dengan kombinasi aktivasi online dan event offline.',
            ],
            [
                'nama_campaign' => 'Brand Awareness Q1',
                'jenis_campaign' => 'Online',
                'status' => 'Aktif',
                'periode_mulai' => '2026-01-01',
                'periode_selesai' => '2026-03-31',
                'target_kpi_awal' => 70.00,
                'alokasi_anggaran_awal' => 300_000_000,
                'deskripsi' => 'Peningkatan brand awareness melalui konten edukatif di media sosial.',
            ],
            [
                'nama_campaign' => 'Event Pameran Jakarta',
                'jenis_campaign' => 'Offline',
                'status' => 'Aktif',
                'periode_mulai' => '2026-03-01',
                'periode_selesai' => '2026-06-30',
                'target_kpi_awal' => 80.00,
                'alokasi_anggaran_awal' => 1_000_000_000,
                'deskripsi' => 'Partisipasi dalam pameran tahunan di Jakarta Convention Center.',
            ],
            [
                'nama_campaign' => 'Back to School Promo',
                'jenis_campaign' => 'Online',
                'status' => 'Aktif',
                'periode_mulai' => '2026-05-01',
                'periode_selesai' => '2026-07-31',
                'target_kpi_awal' => 75.00,
                'alokasi_anggaran_awal' => 400_000_000,
                'deskripsi' => 'Promosi khusus musim kembali ke sekolah untuk produk edukasi.',
            ],
            [
                'nama_campaign' => 'Customer Retention Program',
                'jenis_campaign' => 'Hybrid',
                'status' => 'Non-Aktif',
                'periode_mulai' => '2026-01-01',
                'periode_selesai' => '2026-02-28',
                'target_kpi_awal' => 60.00,
                'alokasi_anggaran_awal' => 200_000_000,
                'deskripsi' => 'Program retensi pelanggan melalui email blast dan WhatsApp broadcast.',
            ],
            [
                'nama_campaign' => 'Influencer Marketing Campaign',
                'jenis_campaign' => 'Online',
                'status' => 'Aktif',
                'periode_mulai' => '2026-04-01',
                'periode_selesai' => '2026-06-30',
                'target_kpi_awal' => 85.00,
                'alokasi_anggaran_awal' => 600_000_000,
                'deskripsi' => 'Kolaborasi dengan 10 influencer untuk promosi produk di Instagram dan TikTok.',
            ],
            [
                'nama_campaign' => 'CSR Community Event',
                'jenis_campaign' => 'Offline',
                'status' => 'Non-Aktif',
                'periode_mulai' => '2025-12-01',
                'periode_selesai' => '2026-02-28',
                'target_kpi_awal' => 50.00,
                'alokasi_anggaran_awal' => 150_000_000,
                'deskripsi' => 'Acara CSR di 3 kota besar untuk membangun citra positif merek.',
            ],
        ];

        $campaigns = [];
        foreach ($data as $d) {
            $campaigns[] = Campaign::create(array_merge($d, ['user_id' => $admin->id]));
        }

        return $campaigns;
    }

    private function createAnggarans(array $campaigns, User $admin, User $keuangan): void
    {
        $configs = [
            0 => [ // Promo Ramadan
                ['nominal_diajukan' => 200_000_000, 'status_workflow' => 'Closed', 'nominal_realisasi' => 185_000_000, 'sisa_saldo' => 15_000_000],
                ['nominal_diajukan' => 150_000_000, 'status_workflow' => 'Approve', 'nominal_realisasi' => 0, 'sisa_saldo' => 150_000_000],
            ],
            1 => [ // Launching Produk X
                ['nominal_diajukan' => 300_000_000, 'status_workflow' => 'Realisasi', 'nominal_realisasi' => 280_000_000, 'sisa_saldo' => 20_000_000],
                ['nominal_diajukan' => 250_000_000, 'status_workflow' => 'Approve', 'nominal_realisasi' => 100_000_000, 'sisa_saldo' => 150_000_000],
                ['nominal_diajukan' => 100_000_000, 'status_workflow' => 'Draft', 'nominal_realisasi' => 0, 'sisa_saldo' => 100_000_000],
            ],
            2 => [ // Brand Awareness
                ['nominal_diajukan' => 150_000_000, 'status_workflow' => 'Closed', 'nominal_realisasi' => 142_000_000, 'sisa_saldo' => 8_000_000],
            ],
            3 => [ // Event Pameran
                ['nominal_diajukan' => 500_000_000, 'status_workflow' => 'Realisasi', 'nominal_realisasi' => 420_000_000, 'sisa_saldo' => 80_000_000],
                ['nominal_diajukan' => 300_000_000, 'status_workflow' => 'Submit', 'nominal_realisasi' => 0, 'sisa_saldo' => 300_000_000],
            ],
            4 => [ // Back to School
                ['nominal_diajukan' => 200_000_000, 'status_workflow' => 'Review', 'nominal_realisasi' => 0, 'sisa_saldo' => 200_000_000],
            ],
            5 => [ // Customer Retention
                ['nominal_diajukan' => 100_000_000, 'status_workflow' => 'Closed', 'nominal_realisasi' => 95_000_000, 'sisa_saldo' => 5_000_000],
                ['nominal_diajukan' => 50_000_000, 'status_workflow' => 'Tolak', 'nominal_realisasi' => 0, 'sisa_saldo' => 50_000_000, 'alasan_penolakan' => 'Anggaran melebihi batas alokasi tahun ini.'],
            ],
            6 => [ // Influencer
                ['nominal_diajukan' => 300_000_000, 'status_workflow' => 'Approve', 'nominal_realisasi' => 50_000_000, 'sisa_saldo' => 250_000_000],
                ['nominal_diajukan' => 200_000_000, 'status_workflow' => 'Draft', 'nominal_realisasi' => 0, 'sisa_saldo' => 200_000_000],
            ],
            7 => [ // CSR
                ['nominal_diajukan' => 100_000_000, 'status_workflow' => 'Closed', 'nominal_realisasi' => 98_000_000, 'sisa_saldo' => 2_000_000],
            ],
        ];

        foreach ($configs as $campaignIdx => $anggaranList) {
            $campaign = $campaigns[$campaignIdx];
            foreach ($anggaranList as $a) {
                $isApproved = in_array($a['status_workflow'], ['Approve', 'Realisasi', 'Closed']);
                Anggaran::create([
                    'campaign_id' => $campaign->id,
                    'user_id' => $admin->id,
                    'approver_id' => $isApproved ? $keuangan->id : null,
                    'nominal_diajukan' => $a['nominal_diajukan'],
                    'nominal_realisasi' => $a['nominal_realisasi'],
                    'sisa_saldo' => $a['sisa_saldo'],
                    'status_workflow' => $a['status_workflow'],
                    'alasan_penolakan' => $a['alasan_penolakan'] ?? null,
                    'tanggal_pengajuan' => in_array($a['status_workflow'], ['Submit', 'Review', 'Approve', 'Realisasi', 'Closed', 'Tolak'])
                        ? now()->subDays(rand(30, 90))
                        : null,
                    'tanggal_approve' => in_array($a['status_workflow'], ['Approve', 'Realisasi', 'Closed'])
                        ? now()->subDays(rand(10, 60))
                        : null,
                    'tanggal_closed' => $a['status_workflow'] === 'Closed'
                        ? now()->subDays(rand(1, 10))
                        : null,
                ]);
            }
        }
    }

    private function createKpiParameters(array $campaigns, User $admin): void
    {
        $indikators = [
            ['nama_indikator' => 'CTR', 'rumus_formula' => '(click / impression) * 100', 'target_kuantitatif' => 3.5, 'periode' => 'Bulanan'],
            ['nama_indikator' => 'Reach', 'rumus_formula' => null, 'target_kuantitatif' => 200000, 'periode' => 'Bulanan'],
            ['nama_indikator' => 'Impression', 'rumus_formula' => null, 'target_kuantitatif' => 500000, 'periode' => 'Bulanan'],
            ['nama_indikator' => 'Click', 'rumus_formula' => null, 'target_kuantitatif' => 10000, 'periode' => 'Bulanan'],
            ['nama_indikator' => 'ROAS', 'rumus_formula' => 'revenue / total_spend', 'target_kuantitatif' => 4.0, 'periode' => 'Keseluruhan'],
        ];

        foreach ($campaigns as $campaign) {
            $count = rand(3, 5);
            $selected = collect($indikators)->shuffle()->take($count);
            foreach ($selected as $ind) {
                KpiParameter::create([
                    'user_id' => $admin->id,
                    'campaign_id' => $campaign->id,
                    'nama_indikator' => $ind['nama_indikator'],
                    'rumus_formula' => $ind['rumus_formula'],
                    'target_kuantitatif' => $ind['target_kuantitatif'] * fake()->randomFloat(2, 0.8, 1.2),
                    'periode' => $ind['periode'],
                ]);
            }
        }
    }

    private function createMatrikIklan(array $campaigns, array $saluranIds, User $admin): void
    {
        $activeCampaigns = collect($campaigns)->filter(fn ($c) => $c->status === 'Aktif');

        foreach ($activeCampaigns as $campaign) {
            $start = Carbon::parse($campaign->periode_mulai);
            $end = Carbon::parse($campaign->periode_selesai);
            $now = Carbon::now();
            $actualEnd = $end->gt($now) ? $now : $end;
            $days = $start->diffInDays($actualEnd);

            $numSaluran = min(count($saluranIds), rand(2, 4));
            $usedSaluran = collect($saluranIds)->shuffle()->take($numSaluran);

            for ($i = 0; $i < $days; $i++) {
                $date = $start->copy()->addDays($i);
                if ($date->isFuture()) {
                    break;
                }

                foreach ($usedSaluran as $salId) {
                    $baseReach = match ($salId) {
                        default => rand(5000, 80000),
                    };

                    $trend = 1 + ($i / max($days, 1)) * fake()->randomFloat(2, -0.3, 0.5);
                    $noise = fake()->randomFloat(2, 0.7, 1.3);

                    $reach = (int) round($baseReach * $trend * $noise);
                    $impression = (int) round($reach * fake()->randomFloat(2, 1.2, 3.0));
                    $click = (int) round($impression * fake()->randomFloat(2, 0.008, 0.06));

                    MatrikIklanHarian::create([
                        'campaign_id' => $campaign->id,
                        'saluran_promosi_id' => $salId,
                        'user_id' => $admin->id,
                        'tanggal_input' => $date->format('Y-m-d'),
                        'reach' => $reach,
                        'impression' => $impression,
                        'click' => $click,
                    ]);
                }
            }
        }
    }

    private function createDokumentasi(array $campaigns, User $admin): void
    {
        $kegiatans = [
            ['nama_kegiatan' => 'Kick-off Meeting Campaign', 'lokasi' => 'Jakarta', 'format_file' => 'Foto', 'jumlah_peserta' => 25, 'anggaran_kegiatan' => 5_000_000],
            ['nama_kegiatan' => 'Photoshoot Produk', 'lokasi' => 'Bandung', 'format_file' => 'Foto', 'jumlah_peserta' => 8, 'anggaran_kegiatan' => 15_000_000],
            ['nama_kegiatan' => 'Video Produksi Iklan', 'lokasi' => 'Surabaya', 'format_file' => 'Video', 'jumlah_peserta' => 15, 'anggaran_kegiatan' => 50_000_000],
            ['nama_kegiatan' => 'Workshop Konten Kreator', 'lokasi' => 'Yogyakarta', 'format_file' => 'Dokumen', 'jumlah_peserta' => 50, 'anggaran_kegiatan' => 10_000_000],
            ['nama_kegiatan' => 'Pameran Hari Pertama', 'lokasi' => 'Jakarta', 'format_file' => 'Foto', 'jumlah_peserta' => 200, 'anggaran_kegiatan' => 25_000_000],
            ['nama_kegiatan' => 'CSR Di Panti Asuhan', 'lokasi' => 'Semarang', 'format_file' => 'Video', 'jumlah_peserta' => 30, 'anggaran_kegiatan' => 10_000_000],
            ['nama_kegiatan' => 'Sosialisasi Internal Tim', 'lokasi' => 'Jakarta', 'format_file' => 'Dokumen', 'jumlah_peserta' => 12, 'anggaran_kegiatan' => 3_000_000],
            ['nama_kegiatan' => ' Influencer Gathering', 'lokasi' => 'Bali', 'format_file' => 'Foto', 'jumlah_peserta' => 20, 'anggaran_kegiatan' => 35_000_000],
            ['nama_kegiatan' => 'Testing Produk ke Konsumen', 'lokasi' => 'Tangerang', 'format_file' => 'Dokumen', 'jumlah_peserta' => 40, 'anggaran_kegiatan' => 8_000_000],
            ['nama_kegiatan' => 'Closing Campaign Review', 'lokasi' => 'Jakarta', 'format_file' => 'Dokumen', 'jumlah_peserta' => 10, 'anggaran_kegiatan' => 2_000_000],
        ];

        foreach ($kegiatans as $idx => $k) {
            $campaign = $campaigns[$idx % count($campaigns)];
            DokumentasiKegiatan::create([
                'campaign_id' => $campaign->id,
                'user_id' => $admin->id,
                'nama_kegiatan' => $k['nama_kegiatan'],
                'tanggal_kegiatan' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
                'lokasi' => $k['lokasi'],
                'pic_kegiatan' => fake()->name(),
                'anggaran_kegiatan' => $k['anggaran_kegiatan'],
                'jumlah_peserta' => $k['jumlah_peserta'],
                'deskripsi_hasil' => fake()->paragraph(2),
                'path_file' => 'uploads/'.fake()->uuid().'.'.strtolower($k['format_file'] === 'Video' ? 'mp4' : ($k['format_file'] === 'Dokumen' ? 'pdf' : 'jpg')),
                'format_file' => $k['format_file'],
                'ukuran_file_mb' => fake()->randomFloat(2, 1, 30),
            ]);
        }
    }

    private function createFeedbacks(array $campaigns, User $admin, User $direktur, User $wadir): void
    {
        $feedbacks = [
            ['user_id' => $direktur->id, 'isi_feedback' => 'Performa CTR campaign ini cukup baik, namun perlu peningkatan di saluran TikTok. Target 5% belum tercapai.', 'is_locked' => true],
            ['user_id' => $wadir->id, 'isi_feedback' => 'Budget utilization sudah mencapai 85%. Perlu review apakah masih within tolerance atau perlu adjustment.', 'is_locked' => true],
            ['user_id' => $admin->id, 'isi_feedback' => 'Data matrik iklan untuk minggu ke-3 menunjukkan peningkatan reach sebesar 15% dari minggu sebelumnya.', 'is_locked' => false],
            ['user_id' => $direktur->id, 'isi_feedback' => 'Dokumentasi kegiatan belum lengkap. Mohon upload foto-foto terkini dari event pameran.', 'is_locked' => false],
            ['user_id' => $admin->id, 'isi_feedback' => 'ROAS campaign ini sudah mencapai 4.5x, melampaui target awal sebesar 4.0x.', 'is_locked' => true],
            ['user_id' => $wadir->id, 'isi_feedback' => 'Kami perlu mengevaluasi ulang alokasi anggaran untuk Q2 mengingat performa Q1 yang beragam.', 'is_locked' => false],
            ['user_id' => $direktur->id, 'isi_feedback' => 'Campaign influencer sudah berjalan 2 minggu. Hasil awal menunjukkan engagement rate yang menjanjikan.', 'is_locked' => true],
            ['user_id' => $admin->id, 'isi_feedback' => 'Closing campaign ini sudah selesai. Semua anggaran sudah terealisasi dan sisa saldo minimal.', 'is_locked' => false],
        ];

        foreach ($feedbacks as $idx => $f) {
            $campaign = $campaigns[$idx % count($campaigns)];
            Feedback::create([
                'campaign_id' => $campaign->id,
                'user_id' => $f['user_id'],
                'isi_feedback' => $f['isi_feedback'],
                'tanggal_feedback' => fake()->dateTimeBetween('-2 months', 'now'),
                'is_locked' => $f['is_locked'],
            ]);
        }
    }

    private function createAuditLogs(User $admin, User $direktur): void
    {
        $logs = [
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Login', 'nama_modul' => 'System', 'ip_address' => '192.168.1.100'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Create', 'nama_modul' => 'Campaign', 'data_after' => ['nama_campaign' => 'Promo Ramadan 2026'], 'ip_address' => '192.168.1.100'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Create', 'nama_modul' => 'Campaign', 'data_after' => ['nama_campaign' => 'Launching Produk X'], 'ip_address' => '192.168.1.100'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Create', 'nama_modul' => 'Anggaran', 'data_after' => ['nominal_diajukan' => 200000000], 'ip_address' => '192.168.1.100'],
            ['user_id' => $direktur->id, 'jenis_aktivitas' => 'Approval', 'nama_modul' => 'Anggaran', 'data_before' => ['status' => 'Submit'], 'data_after' => ['status' => 'Approve'], 'ip_address' => '192.168.1.105'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Edit', 'nama_modul' => 'Campaign', 'data_before' => ['status' => 'Draft'], 'data_after' => ['status' => 'Aktif'], 'ip_address' => '192.168.1.100'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Create', 'nama_modul' => 'Matrik', 'data_after' => ['reach' => 50000, 'impression' => 120000, 'click' => 3500], 'ip_address' => '192.168.1.100'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Create', 'nama_modul' => 'KPI', 'data_after' => ['nama_indikator' => 'CTR', 'target' => 3.5], 'ip_address' => '192.168.1.100'],
            ['user_id' => $direktur->id, 'jenis_aktivitas' => 'Feedback', 'nama_modul' => 'Feedback', 'data_after' => ['isi_feedback' => 'Performa CTR cukup baik'], 'ip_address' => '192.168.1.105'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Export', 'nama_modul' => 'Campaign', 'data_after' => ['format' => 'xlsx', 'rows' => 8], 'ip_address' => '192.168.1.100'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Delete', 'nama_modul' => 'Campaign', 'data_before' => ['nama_campaign' => 'Old Campaign Draft'], 'ip_address' => '192.168.1.100'],
            ['user_id' => $direktur->id, 'jenis_aktivitas' => 'Approval', 'nama_modul' => 'Anggaran', 'data_before' => ['status' => 'Review'], 'data_after' => ['status' => 'Approve'], 'ip_address' => '192.168.1.105'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Edit', 'nama_modul' => 'Matrik', 'data_before' => ['reach' => 45000], 'data_after' => ['reach' => 52000], 'ip_address' => '192.168.1.100'],
            ['user_id' => $admin->id, 'jenis_aktivitas' => 'Create', 'nama_modul' => 'Dokumentasi', 'data_after' => ['nama_kegiatan' => 'Kick-off Meeting'], 'ip_address' => '192.168.1.100'],
            ['user_id' => $direktur->id, 'jenis_aktivitas' => 'Feedback', 'nama_modul' => 'Feedback', 'data_after' => ['isi_feedback' => 'Budget utilization perlu review'], 'ip_address' => '192.168.1.105'],
        ];

        foreach ($logs as $log) {
            AuditLog::create(array_merge($log, [
                'timestamp' => fake()->dateTimeBetween('-2 months', 'now'),
            ]));
        }
    }
}
