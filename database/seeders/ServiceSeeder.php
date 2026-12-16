<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            // ===== HAIR =====
            // Hair Cut
            ['hair', 'Hair Cut', 'Hair Cut Deluxe', 'Wash, Blow/Dry, Catok, Vit', 'Rp 75.000'],
            ['hair', 'Hair Cut', 'Hair Cut Premium', 'Wash, Blow/Dry, Catok, Hair Tonic, Vit', 'Rp 100.000'],
            ['hair', 'Hair Cut', 'Hair Cut / Fringe', 'Woman, Teenager, Kids', 'Rp 35.000 - 50.000'],
            ['hair', 'Hair Cut', 'Hair Wash Blow / Catok', 'Hair Tonic, Vit', 'Rp 50.000 - 100.000'],
            ['hair', 'Hair Cut', 'Hair Style', 'Curly, Blow, Straight', 'Rp 30.000 - 100.000'],
            ['hair', 'Hair Cut', 'Hair Wash / Dry', 'Hair Tonic, Vit', 'Rp 35.000 - 50.000'],
            ['hair', 'Hair Cut', 'Potong Poni', null, 'Rp 20.000'],
            // Hair Coloring
            ['hair', 'Hair Coloring', 'Warna Basic', 'Coloring non bleaching', 'Rp 300.000 - 500.000'],
            ['hair', 'Hair Coloring', 'Warna Fashion Full Head', 'Coloring dengan bleaching full', 'Rp 500.000 - 1.000.000'],
            ['hair', 'Hair Coloring', 'Warna Peek A Boo', '2 warna berbeda luar & dalam', 'Rp 400.000 - 800.000'],
            ['hair', 'Hair Coloring', 'Warna Highlighted', 'Rambut terlihat lebih terang', 'Rp 400.000 - 800.000'],
            ['hair', 'Hair Coloring', 'Warna Balayage', 'Highlight secara vertikal', 'Rp 500.000 - 1.000.000'],
            ['hair', 'Hair Coloring', 'Toning', null, 'Rp 200.000 - 500.000'],
            // Hair Treatment
            ['hair', 'Hair Treatment', 'Keratin', 'Harga tergantung panjang dan ketebalan rambut', 'Rp 400.000 - 800.000'],
            ['hair', 'Hair Treatment', 'Smoothing', 'Harga tergantung panjang dan ketebalan rambut', 'Rp 300.000 - 800.000'],
            ['hair', 'Hair Treatment', 'Creambath Reguler', 'Catok, Vit, Pijat Kepala', 'Rp 100.000'],
            ['hair', 'Hair Treatment', 'Creambath Deluxe', 'Catok, Hair Tonic, Vit, Pijat Kepala & Punggung', 'Rp 130.000'],
            ['hair', 'Hair Treatment', 'Creambath Premium', 'Catok, Hair Tonic, Vit, Pijat Kepala, Punggung & Tangan', 'Rp 150.000'],
            ['hair', 'Hair Treatment', 'Hair Mask', 'Hair Tonic, Vit, Catok, Pijat Punggung', 'Rp 100.000'],
            // Hair Extension
            ['hair', 'Hair Extension', 'Rambut Extension', 'Per Helai Rambut', 'Rp 7.000 - 30.000'],
            ['hair', 'Hair Extension', 'Pasang Ring', 'Per Helai Rambut', 'Rp 3.000'],
            ['hair', 'Hair Extension', 'Pasang Kepang', 'Per Helai Rambut', 'Rp 5.000'],
            ['hair', 'Hair Extension', 'Servis Extension', 'Per Helai Rambut', 'Rp 2.000'],
            ['hair', 'Hair Extension', 'Buka Extension', 'Per Helai Rambut', 'Rp 1.000'],

            // ===== NAIL =====
            ['nail', 'Nail Art', 'Basic Nail Art', 'Pola Dasar Dengan Satu Warna', 'Rp 100.000'],
            ['nail', 'Nail Art', 'Nails Extension', 'Nail Dengan Kuku Tambahan', 'Rp 200.000'],
            ['nail', 'Nail Art', 'Permotif', 'Harga Per Kuku', 'Rp 5.000 - 10.000'],
            ['nail', 'Nail Art', 'Aksesoris Tambahan', 'Harga Per Kuku', 'Rp 5.000 - 10.000'],
            ['nail', 'Nail Art', 'Remove Extension', 'Harga Per Kuku', 'Rp 7.000 - 10.000'],
            ['nail', 'Nail Art', 'Remove Basic', 'Harga Per Kuku', 'Rp 5.000 - 10.000'],
            ['nail', 'Nail Care', 'Manicure', 'Membersihkan & mempercantik kuku jari, tangan serta pijat', 'Rp 100.000'],
            ['nail', 'Nail Care', 'Pedicure', 'Membetuk kuku jari lebih cantik, nailart serta pijat', 'Rp 150.000'],
            ['nail', 'Nail Care', 'Manicure Pedicure', 'Mengangkat sel kulit mati, kulit menjadi lebih halus', 'Rp 200.000'],

            // ===== EYELASH =====
            ['eyelash', 'Eyelash', 'Eyelash Natural Single', null, 'Rp 100.000'],
            ['eyelash', 'Eyelash', 'Eyelash Natural Classic', null, 'Rp 150.000'],
            ['eyelash', 'Eyelash', 'Eyelash Double', null, 'Rp 175.000'],
            ['eyelash', 'Eyelash', 'Eyelash 3D', null, 'Rp 175.000'],
            ['eyelash', 'Eyelash', 'Eyelash 5D', null, 'Rp 200.000'],
            ['eyelash', 'Eyelash', 'Eyelash (Anime, Cat Eye)', null, 'Rp 200.000'],
            ['eyelash', 'Eyelash', 'Eyelash 7D (Brown, Black)', null, 'Rp 250.000'],
            ['eyelash', 'Eyelash', 'Remove Eyelash', null, 'Rp 50.000 - 75.000'],

            // ===== EYEBROW =====
            ['eyebrow', 'Eyebrow', 'Henna Alis', null, 'Rp 50.000'],
            ['eyebrow', 'Eyebrow', 'Sulam Alis', null, 'Rp 1.200.000'],

            // ===== SPA & MASSAGE =====
            ['spa', 'Spa & Massage', 'Lulur', null, 'Rp 150.000'],
            ['spa', 'Spa & Massage', 'Lulur & Massage', null, 'Rp 250.000'],
            ['spa', 'Spa & Massage', 'Underarm', null, 'Rp 125.000'],
            ['spa', 'Spa & Massage', 'Waxing Tangan', null, 'Rp 80.000'],
            ['spa', 'Spa & Massage', 'Waxing Kaki', null, 'Rp 120.000'],
            ['spa', 'Spa & Massage', 'Waxing Full Body', null, 'Rp 200.000'],

            // ===== FACIAL =====
            ['facial', 'Facial Treatment', 'Facial Komedo', 'Eksfoliasi kulit dan menghilangkan komedo', 'Rp 100.000'],
            ['facial', 'Facial Treatment', 'Facial Acne / Whitening', 'Mencerahkan kulit, mengurangi bakteri jerawat', 'Rp 125.000'],
            ['facial', 'Facial Treatment', 'Antioxidant Facial', 'Kulit tetap sehat, cerah, melawan tanda penuaan', 'Rp 150.000'],
            ['facial', 'Facial Treatment', 'Oxygen Facial', 'Meremajakan sel-sel kulit dengan oksigen', 'Rp 150.000'],
            ['facial', 'Facial Treatment', 'LED Facial', 'Merawat masalah penuaan, jerawat & sensitivitas', 'Rp 150.000'],
            ['facial', 'Facial Treatment', 'Anti Aging / Gold Facial', 'Merangsang produksi kolagen dan protein', 'Rp 150.000'],
            ['facial', 'Facial Treatment', 'Microdermabrasion Facial', 'Pengangkatan sel kulit mati, regenerasi kulit baru', 'Rp 200.000'],
        ];

        // Estimasi durasi (menit) default per subkategori.
        $durasiSub = [
            'Hair Cut'         => 30,
            'Hair Coloring'    => 120,
            'Hair Treatment'   => 90,
            'Hair Extension'   => 60,
            'Nail Art'         => 90,
            'Nail Care'        => 60,
            'Eyelash'          => 90,
            'Eyebrow'          => 30,
            'Spa & Massage'    => 90,
            'Facial Treatment' => 60,
        ];

        // Override per nama layanan untuk yang jelas lebih cepat/lama.
        $durasiNama = [
            'Hair Cut Deluxe'          => 60,
            'Hair Cut Premium'         => 60,
            'Potong Poni'              => 30,
            'Warna Fashion Full Head'  => 180,
            'Warna Balayage'           => 180,
            'Keratin'                  => 180,
            'Smoothing'                => 180,
            'Hair Mask'                => 60,
            'Creambath Reguler'        => 60,
            'Nails Extension'          => 120,
            'Manicure Pedicure'        => 120,
            'Remove Eyelash'           => 30,
            'Sulam Alis'               => 180,
            'Henna Alis'               => 30,
            'Underarm'                 => 30,
            'Waxing Tangan'            => 30,
            'Waxing Full Body'         => 120,
            'Lulur & Massage'          => 120,
        ];

        foreach ($services as [$category, $subcategory, $name, $description, $price]) {
            $durasi = $durasiNama[$name] ?? ($durasiSub[$subcategory] ?? 30);

            Service::updateOrCreate(
                ['name' => $name],
                [
                    'category'         => $category,
                    'subcategory'      => $subcategory,
                    'description'      => $description,
                    'price'            => $price,
                    'duration_minutes' => $durasi,
                ]
            );
        }
    }
}
