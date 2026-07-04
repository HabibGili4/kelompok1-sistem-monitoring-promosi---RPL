<?php

namespace Database\Factories;

use App\Models\DokumentasiKegiatan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DokumentasiKegiatanFactory extends Factory
{
    protected $model = DokumentasiKegiatan::class;

    public function definition(): array
    {
        $format = fake()->randomElement(['Foto', 'Video', 'Dokumen', 'Lainnya']);

        return [
            'campaign_id' => null,
            'user_id' => User::factory(),
            'nama_kegiatan' => fake()->words(3, true).' Documentation',
            'tanggal_kegiatan' => fake()->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'lokasi' => fake()->city(),
            'pic_kegiatan' => fake()->name(),
            'anggaran_kegiatan' => fake()->randomElement([5_000_000, 10_000_000, 15_000_000, 25_000_000, 50_000_000]),
            'jumlah_peserta' => fake()->numberBetween(10, 500),
            'deskripsi_hasil' => fake()->paragraph(2),
            'path_file' => 'uploads/'.fake()->uuid().'.'.match ($format) {
                'Foto' => 'jpg',
                'Video' => 'mp4',
                'Dokumen' => 'pdf',
                default => 'txt',
            },
            'format_file' => $format,
            'ukuran_file_mb' => fake()->randomFloat(2, 0.5, 50),
        ];
    }
}
