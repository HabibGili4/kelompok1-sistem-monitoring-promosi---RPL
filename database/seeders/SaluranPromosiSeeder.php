<?php

namespace Database\Seeders;

use App\Models\SaluranPromosi;
use Illuminate\Database\Seeder;

class SaluranPromosiSeeder extends Seeder
{
    public function run(): void
    {
        $channels = [
            ['nama_saluran' => 'Meta Ads (Facebook & Instagram)', 'status' => 'Aktif'],
            ['nama_saluran' => 'Google Ads (Search & Display)', 'status' => 'Aktif'],
            ['nama_saluran' => 'TikTok Ads', 'status' => 'Aktif'],
            ['nama_saluran' => 'YouTube Ads', 'status' => 'Aktif'],
            ['nama_saluran' => 'X (Twitter) Ads', 'status' => 'Aktif'],
            ['nama_saluran' => 'LinkedIn Ads', 'status' => 'Aktif'],
            ['nama_saluran' => 'Spotify Ads', 'status' => 'Aktif'],
            ['nama_saluran' => 'Billboard / Spanduk Fisik', 'status' => 'Aktif'],
            ['nama_saluran' => 'Kegiatan Lapangan (Event)', 'status' => 'Aktif'],
            ['nama_saluran' => 'Flyer / Brosur', 'status' => 'Aktif'],
            ['nama_saluran' => 'SMS Blast', 'status' => 'Aktif'],
            ['nama_saluran' => 'Email Marketing', 'status' => 'Aktif'],
            ['nama_saluran' => 'WhatsApp Broadcast', 'status' => 'Aktif'],
            ['nama_saluran' => 'Lainnya', 'status' => 'Aktif'],
        ];

        foreach ($channels as $channel) {
            SaluranPromosi::firstOrCreate(['nama_saluran' => $channel['nama_saluran']], $channel);
        }

        $this->command->info(count($channels).' Saluran Promosi seeded.');
    }
}
