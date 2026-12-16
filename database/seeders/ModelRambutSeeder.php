<?php

namespace Database\Seeders;

use App\Models\ModelRambut;
use Illuminate\Database\Seeder;

class ModelRambutSeeder extends Seeder
{
    /**
     * Gambar di public/images/hairstyles/ masih PLACEHOLDER.
     * Ganti dengan foto berlisensi bebas / milik salon: satu orang, wajah menghadap depan,
     * rambut terlihat jelas, minimal 1024x1024 px. Nama file harus tetap sama.
     */
    public function run(): void
    {
        $models = [
            ['Butterfly Cut', 'butterfly-cut.png', 'Layer bertingkat dengan bagian depan pendek membingkai wajah, memberi volume ringan.'],
            ['Wolf Cut', 'wolf-cut.png', 'Perpaduan shag dan mullet dengan tekstur bervolume di bagian atas.'],
            ['Hime Cut', 'hime-cut.png', 'Potongan rata khas Jepang dengan poni depan dan sisi pendek membingkai wajah.'],
            ['Curly Bob', 'curly-bob.png', 'Bob ikal sebahu dengan volume alami dan tekstur bouncy.'],
            ['Pixie Cut', 'pixie-cut.png', 'Potongan pendek praktis yang menonjolkan bentuk wajah.'],
            ['Jellyfish Cut', 'jellyfish-cut.png', 'Potongan pendek di atas dengan rambut panjang di bawah, menyerupai ubur-ubur.'],
            ['Oval Layer Cut', 'oval-layer-cut.png', 'Layer membentuk oval membingkai wajah dengan ujung lembut.'],
            ['Long Bob Cut', 'long-bob-cut.png', 'Bob panjang sebahu, modern dan serbaguna.'],
            ['Short Bob Cut', 'short-bob-cut.jpg', 'Bob pendek di atas bahu, rapi dan elegan.'],
            ['Bixie Cut', 'bixie-cut.png', 'Gabungan bob dan pixie, pendek tapi tetap feminin.'],
        ];

        foreach ($models as [$nama, $file, $deskripsi]) {
            ModelRambut::updateOrCreate(
                ['nama_model' => $nama],
                [
                    'deskripsi'        => $deskripsi,
                    'gambar_referensi' => "images/hairstyles/{$file}",
                    'gambar_warna'     => null,
                    'thumbnail'        => "images/hairstyles/{$file}",
                ]
            );
        }

        ModelRambut::whereNotIn('nama_model', array_column($models, 0))->delete();
    }
}
