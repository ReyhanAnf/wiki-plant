<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plant;
use App\Models\ArTarget;

class PlantSeeder extends Seeder
{
    public function run()
    {
        // 1. Monstera Deliciosa
        $monstera = Plant::create([
            'name' => 'Monstera Deliciosa',
            'species' => 'Monstera deliciosa',
            'family' => 'Araceae',
            'origin' => 'Amerika Tengah',
            'description' => 'Tanaman hias tropis populer dengan daun besar dan berlubang alami.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '18-30°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Lap daun secara rutin agar tetap sehat dan mengkilap.',
            'planted_at' => now()->subMonths(6),
        ]);

        ArTarget::create([
            'plant_id' => $monstera->id,
            'title' => 'Monstera King',
            'description' => '<p><strong>Tips Rawat:</strong> Jaga kelembapan tanah, hindari sinar matahari langsung.</p>',
            'image_url' => 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://en.wikipedia.org/wiki/Monstera_deliciosa',
            'cta_text' => 'Baca Selengkapnya',
            'is_active' => true,
        ]);

        // 2. Tomat Ceri
        $tomato = Plant::create([
            'name' => 'Tomat Ceri',
            'species' => 'Solanum lycopersicum var. cerasiforme',
            'family' => 'Solanaceae',
            'origin' => 'Amerika Selatan',
            'description' => 'Tomat kecil dengan rasa manis, cocok ditanam di pot.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '20-27°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Gunakan ajir agar batang kuat menopang buah.',
            'planted_at' => now()->subDays(30),
        ]);

        ArTarget::create([
            'plant_id' => $tomato->id,
            'title' => 'Tomat Ceri di Kebun',
            'description' => '<p><strong>Tips Rawat:</strong> Siram rutin dan beri pupuk organik.</p>',
            'image_url' => 'https://images.unsplash.com/photo-1518977822534-7049a61ee0c2?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://en.wikipedia.org/wiki/Cherry_tomato',
            'cta_text' => 'Baca Selengkapnya',
            'is_active' => true,
        ]);

        // 3. Lidah Mertua
        $snakePlant = Plant::create([
            'name' => 'Lidah Mertua',
            'species' => 'Sansevieria trifasciata',
            'family' => 'Asparagaceae',
            'origin' => 'Afrika Barat',
            'description' => 'Tanaman hias tahan banting dan pembersih udara.',
            'care_level' => 'easy',
            'sunlight' => 'shade',
            'watering' => 'sparse',
            'temperature' => '15-35°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Hindari penyiraman berlebih.',
            'planted_at' => now()->subYear(),
        ]);

        ArTarget::create([
            'plant_id' => $snakePlant->id,
            'title' => 'Sansevieria',
            'description' => '<p><strong>Manfaat:</strong> Menyerap polutan udara.</p>',
            'image_url' => 'https://images.unsplash.com/photo-1584589167171-5cae4d650720?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Manfaat',
            'is_active' => true,
        ]);

        // 4. Cabai Rawit
        $p4 = Plant::create([
            'name' => 'Cabai Rawit',
            'species' => 'Capsicum frutescens',
            'family' => 'Solanaceae',
            'origin' => 'Amerika',
            'description' => 'Cabai kecil dengan rasa pedas kuat.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '24-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Pangkas pucuk untuk merangsang percabangan.',
            'planted_at' => now()->subDays(45),
        ]);

        ArTarget::create([
            'plant_id' => $p4->id,
            'title' => 'Cabai Rawit',
            'description' => 'Hati-hati, rasanya sangat pedas!',
            'image_url' => 'https://images.unsplash.com/photo-1563200845-d86dc84d59bd?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://id.wikipedia.org/wiki/Cabai_rawit',
            'cta_text' => 'Baca Selengkapnya',
            'is_active' => true,
        ]);

        // 5. Lidah Buaya
        $p5 = Plant::create([
            'name' => 'Lidah Buaya',
            'species' => 'Aloe vera',
            'family' => 'Asphodelaceae',
            'origin' => 'Afrika Utara',
            'description' => 'Tanaman obat dengan gel serbaguna.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'sparse',
            'temperature' => '18-32°C',
            'category' => 'Tanaman Obat',
            'notes' => 'Gunakan media tanam berdrainase baik.',
            'planted_at' => now()->subDays(20),
        ]);

        ArTarget::create([
            'plant_id' => $p5->id,
            'title' => 'Aloe Vera',
            'description' => 'Gelnya bisa menyembuhkan luka bakar ringan.',
            'image_url' => 'https://images.unsplash.com/photo-1550159679-503463a9483d?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://en.wikipedia.org/wiki/Aloe_vera',
            'cta_text' => 'Manfaat Aloe Vera',
            'is_active' => true,
        ]);

        // 6. Kemangi
        $basil = Plant::create([
            'name' => 'Kemangi',
            'species' => 'Ocimum basilicum',
            'family' => 'Lamiaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Daun aromatik untuk lalapan dan masakan.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Panen rutin agar tidak cepat berbunga.',
            'planted_at' => now()->subDays(25),
        ]);

        ArTarget::create([
            'plant_id' => $basil->id,
            'title' => 'Kemangi Segar',
            'description' => 'Aroma khas dan kaya antioksidan.',
            'image_url' => 'https://images.unsplash.com/photo-1601614740706-e7e0e7a46747?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://id.wikipedia.org/wiki/Kemangi',
            'cta_text' => 'Pelajari',
            'is_active' => true,
        ]);

        // 7. Bayam Hijau
        $p7 = Plant::create([
            'name' => 'Bayam Hijau',
            'species' => 'Amaranthus tricolor',
            'family' => 'Amaranthaceae',
            'origin' => 'Asia',
            'description' => 'Sayuran hijau kaya zat besi.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Siap panen dalam 3–4 minggu.',
            'planted_at' => now()->subDays(18),
        ]);

        ArTarget::create([
            'plant_id' => $p7->id,
            'title' => 'Bayam Popeye',
            'description' => 'Sumber zat besi yang sangat baik.',
            'image_url' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Lihat Nutrisi',
            'is_active' => true,
        ]);

        // 8. Pakcoy
        $p8 = Plant::create([
            'name' => 'Pakcoy',
            'species' => 'Brassica rapa subsp. chinensis',
            'family' => 'Brassicaceae',
            'origin' => 'Tiongkok',
            'description' => 'Sayuran daun populer dalam masakan Asia.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'frequent',
            'temperature' => '18-28°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Hindari genangan air.',
            'planted_at' => now()->subDays(22),
        ]);

        ArTarget::create([
            'plant_id' => $p8->id,
            'title' => 'Pakcoy Segar',
            'description' => 'Enak ditumis dengan bawang putih.',
            'image_url' => 'https://images.unsplash.com/photo-1536622830843-02f06b99616d?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Resep Pakcoy',
            'is_active' => true,
        ]);

        // 9. Mint
        $mint = Plant::create([
            'name' => 'Mint',
            'species' => 'Mentha',
            'family' => 'Lamiaceae',
            'origin' => 'Eropa',
            'description' => 'Tanaman aromatik dengan rasa segar.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'frequent',
            'temperature' => '15-25°C',
            'category' => 'Tanaman Herbal',
            'notes' => 'Perlu pemangkasan rutin agar tidak invasif.',
            'planted_at' => now()->subMonths(2),
        ]);

        ArTarget::create([
            'plant_id' => $mint->id,
            'title' => 'Daun Mint',
            'description' => 'Digunakan untuk minuman dan aromaterapi.',
            'image_url' => 'https://images.unsplash.com/photo-1626466367332-90d79d63c5d6?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://en.wikipedia.org/wiki/Mentha',
            'cta_text' => 'Referensi',
            'is_active' => true,
        ]);

        // 10. Sirih
        $p10 = Plant::create([
            'name' => 'Sirih',
            'species' => 'Piper betle',
            'family' => 'Piperaceae',
            'origin' => 'Asia Tropis',
            'description' => 'Tanaman tradisional dengan banyak khasiat.',
            'care_level' => 'medium',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '22-30°C',
            'category' => 'Tanaman Obat',
            'notes' => 'Gunakan media rambat.',
            'planted_at' => now()->subMonths(3),
        ]);

        ArTarget::create([
            'plant_id' => $p10->id,
            'title' => 'Daun Sirih',
            'description' => 'Antibiotik alami yang kuat.',
            'image_url' => 'https://images.unsplash.com/photo-1590483863777-767855079a49?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Manfaat Kesehatan',
            'is_active' => true,
        ]);

        // 11. Anggrek Bulan
        $orchid = Plant::create([
            'name' => 'Anggrek Bulan',
            'species' => 'Phalaenopsis amabilis',
            'family' => 'Orchidaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Tanaman hias berbunga dengan kelopak indah dan tahan lama.',
            'care_level' => 'medium',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '18-30°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Gunakan media pakis atau arang, hindari tanah padat.',
            'planted_at' => now()->subMonths(4),
        ]);

        ArTarget::create([
            'plant_id' => $orchid->id,
            'title' => 'Anggrek Bulan',
            'description' => 'Anggrek nasional Indonesia dengan bunga elegan.',
            'image_url' => 'https://images.unsplash.com/photo-1566914565345-d01865b4c449?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://id.wikipedia.org/wiki/Anggrek_bulan',
            'cta_text' => 'Info Lengkap',
            'is_active' => true,
        ]);

        // 12. Lavender
        $p12 = Plant::create([
            'name' => 'Lavender',
            'species' => 'Lavandula',
            'family' => 'Lamiaceae',
            'origin' => 'Mediterania',
            'description' => 'Tanaman aromatik dengan bunga ungu dan aroma menenangkan.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'sparse',
            'temperature' => '15-30°C',
            'category' => 'Tanaman Herbal',
            'notes' => 'Butuh sirkulasi udara baik dan tanah berdrainase tinggi.',
            'planted_at' => now()->subMonths(2),
        ]);

        ArTarget::create([
            'plant_id' => $p12->id,
            'title' => 'Bunga Lavender',
            'description' => 'Aromanya membantu relaksasi tidur.',
            'image_url' => 'https://images.unsplash.com/photo-1496062031763-3f2305037d0d?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Aromaterapi',
            'is_active' => true,
        ]);

        // 13. Rosemary
        $rosemary = Plant::create([
            'name' => 'Rosemary',
            'species' => 'Salvia rosmarinus',
            'family' => 'Lamiaceae',
            'origin' => 'Mediterania',
            'description' => 'Herbal aromatik yang sering digunakan sebagai bumbu dan obat.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'sparse',
            'temperature' => '18-30°C',
            'category' => 'Tanaman Herbal',
            'notes' => 'Tidak suka tanah lembap berlebihan.',
            'planted_at' => now()->subMonths(3),
        ]);

        ArTarget::create([
            'plant_id' => $rosemary->id,
            'title' => 'Rosemary Herb',
            'description' => 'Digunakan untuk masakan dan aromaterapi.',
            'image_url' => 'https://images.unsplash.com/photo-1596160563456-cc56734c2ce2?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://en.wikipedia.org/wiki/Rosemary',
            'cta_text' => 'Referensi',
            'is_active' => true,
        ]);

        // 14. Selada
        $p14 = Plant::create([
            'name' => 'Selada',
            'species' => 'Lactuca sativa',
            'family' => 'Asteraceae',
            'origin' => 'Mediterania',
            'description' => 'Sayuran daun segar untuk salad.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'frequent',
            'temperature' => '15-25°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Panen muda untuk rasa terbaik.',
            'planted_at' => now()->subDays(20),
        ]);

        ArTarget::create([
            'plant_id' => $p14->id,
            'title' => 'Green Lettuce',
            'description' => 'Segar dan renyah untuk salad sehat.',
            'image_url' => 'https://images.unsplash.com/photo-1622206151226-18ca0c960a9e?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Lihat Tips Panen',
            'is_active' => true,
        ]);

        // 15. Kaktus Mini
        $p15 = Plant::create([
            'name' => 'Kaktus Mini',
            'species' => 'Cactaceae',
            'family' => 'Cactaceae',
            'origin' => 'Amerika',
            'description' => 'Tanaman hias kecil yang tahan kering.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'sparse',
            'temperature' => '20-35°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Siram maksimal 1–2 kali per minggu.',
            'planted_at' => now()->subMonths(5),
        ]);

        ArTarget::create([
            'plant_id' => $p15->id,
            'title' => 'Mini Cactus',
            'description' => 'Hiasan meja yang minim perawatan.',
            'image_url' => 'https://images.unsplash.com/photo-1519397154345-4299b64dd91f?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Lihat Galeri',
            'is_active' => true,
        ]);

        // 16. Puring
        $puring = Plant::create([
            'name' => 'Puring',
            'species' => 'Codiaeum variegatum',
            'family' => 'Euphorbiaceae',
            'origin' => 'Asia Tropis',
            'description' => 'Tanaman hias daun dengan warna mencolok.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '22-32°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Warna daun lebih cerah jika terkena matahari.',
            'planted_at' => now()->subMonths(4),
        ]);

        ArTarget::create([
            'plant_id' => $puring->id,
            'title' => 'Puring Warna-warni',
            'description' => 'Daun dekoratif dengan kombinasi warna unik.',
            'image_url' => 'https://images.unsplash.com/photo-1619427321528-769493902306?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Lihat Detail',
            'is_active' => true,
        ]);

        // 17. Sawi Hijau
        $p17 = Plant::create([
            'name' => 'Sawi Hijau',
            'species' => 'Brassica juncea',
            'family' => 'Brassicaceae',
            'origin' => 'Asia',
            'description' => 'Sayuran hijau untuk tumisan dan sup.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '18-28°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Siap panen 30 hari.',
            'planted_at' => now()->subDays(25),
        ]);

        ArTarget::create([
            'plant_id' => $p17->id,
            'title' => 'Sawi Caisim',
            'description' => 'Cepat panen dan mudah ditanam.',
            'image_url' => 'https://images.unsplash.com/photo-1518567154095-2cc2574e98f7?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Tips Budidaya',
            'is_active' => true,
        ]);

        // 18. Jahe
        $ginger = Plant::create([
            'name' => 'Jahe',
            'species' => 'Zingiber officinale',
            'family' => 'Zingiberaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Rimpang herbal dengan banyak manfaat kesehatan.',
            'care_level' => 'medium',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Obat',
            'notes' => 'Gunakan tanah gembur dan kaya organik.',
            'planted_at' => now()->subMonths(6),
        ]);

        ArTarget::create([
            'plant_id' => $ginger->id,
            'title' => 'Jahe Herbal',
            'description' => 'Digunakan untuk minuman dan pengobatan tradisional.',
            'image_url' => 'https://images.unsplash.com/photo-1608514120364-897db66a6a4d?auto=format&fit=crop&q=80&w=800',
            'cta_link' => 'https://id.wikipedia.org/wiki/Jahe',
            'cta_text' => 'Manfaat Jahe',
            'is_active' => true,
        ]);

        // 19. Pandan
        $p19 = Plant::create([
            'name' => 'Pandan',
            'species' => 'Pandanus amaryllifolius',
            'family' => 'Pandanaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Tanaman aromatik untuk masakan dan pewangi alami.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'frequent',
            'temperature' => '22-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Sukai tanah lembap.',
            'planted_at' => now()->subMonths(4),
        ]);

        ArTarget::create([
            'plant_id' => $p19->id,
            'title' => 'Pandan Wangi',
            'description' => 'Pewarna dan pengharum alami makanan.',
            'image_url' => 'https://images.unsplash.com/photo-1619934661858-a83d724c965e?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Kegunaan',
            'is_active' => true,
        ]);

        // 20. Serai
        $p20 = Plant::create([
            'name' => 'Serai',
            'species' => 'Cymbopogon citratus',
            'family' => 'Poaceae',
            'origin' => 'Asia Tropis',
            'description' => 'Tanaman aromatik dengan aroma lemon segar.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '20-32°C',
            'category' => 'Tanaman Herbal',
            'notes' => 'Panen batang setelah cukup besar.',
            'planted_at' => now()->subMonths(5),
        ]);

        ArTarget::create([
            'plant_id' => $p20->id,
            'title' => 'Serai Dapur',
            'description' => 'Bumbu dapur dan pengusir nyamuk alami.',
            'image_url' => 'https://images.unsplash.com/photo-1616521743633-89bd24e81504?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Serai',
            'is_active' => true,
        ]);

        // 21. Melati
        $p21 = Plant::create([
            'name' => 'Melati',
            'species' => 'Jasminum sambac',
            'family' => 'Oleaceae',
            'origin' => 'Asia Selatan',
            'description' => 'Tanaman berbunga dengan aroma harum khas.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Rajin dipangkas agar berbunga lebat.',
            'planted_at' => now()->subMonths(6),
        ]);

        ArTarget::create([
            'plant_id' => $p21->id,
            'title' => 'Bunga Melati',
            'description' => 'Simbol kesucian dan keanggunan.',
            'image_url' => 'https://images.unsplash.com/photo-1595133678097-40277bd66683?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Makna Bunga',
            'is_active' => true,
        ]);

        // 22. Kenanga
        $p22 = Plant::create([
            'name' => 'Kenanga',
            'species' => 'Cananga odorata',
            'family' => 'Annonaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Tanaman penghasil bunga aromatik.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '22-32°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Cocok ditanam di halaman terbuka.',
            'planted_at' => now()->subYear(),
        ]);

        ArTarget::create([
            'plant_id' => $p22->id,
            'title' => 'Bunga Kenanga',
            'description' => 'Sering digunakan untuk parfum dan upacara adat.',
            'image_url' => 'https://images.unsplash.com/photo-1606041008023-472dfb5e530f?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Kenanga',
            'is_active' => true,
        ]);

        // 23. Bougenville
        $p23 = Plant::create([
            'name' => 'Bougenville',
            'species' => 'Bougainvillea spectabilis',
            'family' => 'Nyctaginaceae',
            'origin' => 'Amerika Selatan',
            'description' => 'Tanaman hias berbunga cerah dan tahan panas.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'sparse',
            'temperature' => '24-35°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Minim air untuk merangsang bunga.',
            'planted_at' => now()->subMonths(8),
        ]);

        ArTarget::create([
            'plant_id' => $p23->id,
            'title' => 'Bougenville Indah',
            'description' => 'Bunga kertas yang tahan panas terik.',
            'image_url' => 'https://images.unsplash.com/photo-1634211110034-754f9d273760?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Varian Warna',
            'is_active' => true,
        ]);

        // 24. Bunga Sepatu
        $p24 = Plant::create([
            'name' => 'Bunga Sepatu',
            'species' => 'Hibiscus rosa-sinensis',
            'family' => 'Malvaceae',
            'origin' => 'Asia Tropis',
            'description' => 'Tanaman hias dengan bunga besar berwarna cerah.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '20-32°C',
            'category' => 'Tanaman Hias',
            'notes' => 'Bunga mekar optimal di bawah matahari penuh.',
            'planted_at' => now()->subMonths(7),
        ]);

        ArTarget::create([
            'plant_id' => $p24->id,
            'title' => 'Hibiscus',
            'description' => 'Bunga raya dengan warna-warni memikat.',
            'image_url' => 'https://images.unsplash.com/photo-1564750974861-512eb9298377?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Lihat Jenis',
            'is_active' => true,
        ]);

        // 25. Teratai
        $p25 = Plant::create([
            'name' => 'Teratai',
            'species' => 'Nymphaea',
            'family' => 'Nymphaeaceae',
            'origin' => 'Asia',
            'description' => 'Tanaman air dengan bunga indah.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '22-30°C',
            'category' => 'Tanaman Air',
            'notes' => 'Gunakan kolam dengan air tenang.',
            'planted_at' => now()->subMonths(10),
        ]);

        ArTarget::create([
            'plant_id' => $p25->id,
            'title' => 'Teratai Air',
            'description' => 'Keindahan di atas air tenang.',
            'image_url' => 'https://images.unsplash.com/photo-1542461927-9694e824c13a?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Filosofi Teratai',
            'is_active' => true,
        ]);

        // 26. Terong
        $p26 = Plant::create([
            'name' => 'Terong',
            'species' => 'Solanum melongena',
            'family' => 'Solanaceae',
            'origin' => 'Asia Selatan',
            'description' => 'Sayuran buah untuk berbagai masakan.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '22-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Gunakan ajir saat mulai berbuah.',
            'planted_at' => now()->subDays(40),
        ]);

        ArTarget::create([
            'plant_id' => $p26->id,
            'title' => 'Terong Ungu',
            'description' => 'Kaya serat dan antioksidan.',
            'image_url' => 'https://images.unsplash.com/photo-1615485925694-a623430e3acb?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Resep Terong',
            'is_active' => true,
        ]);

        // 27. Mentimun
        $p27 = Plant::create([
            'name' => 'Mentimun',
            'species' => 'Cucumis sativus',
            'family' => 'Cucurbitaceae',
            'origin' => 'Asia Selatan',
            'description' => 'Sayuran segar dengan kandungan air tinggi.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Butuh rambatan untuk hasil optimal.',
            'planted_at' => now()->subDays(28),
        ]);

        ArTarget::create([
            'plant_id' => $p27->id,
            'title' => 'Mentimun Segar',
            'description' => 'Cocok untuk lalapan dan perawatan kulit.',
            'image_url' => 'https://images.unsplash.com/photo-1449300079323-02e209d9d3a6?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Khasiat Timun',
            'is_active' => true,
        ]);

        // 28. Semangka
        $p28 = Plant::create([
            'name' => 'Semangka',
            'species' => 'Citrullus lanatus',
            'family' => 'Cucurbitaceae',
            'origin' => 'Afrika',
            'description' => 'Buah besar dengan rasa manis dan segar.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '24-34°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Kurangi air saat buah mendekati panen.',
            'planted_at' => now()->subMonths(2),
        ]);

        ArTarget::create([
            'plant_id' => $p28->id,
            'title' => 'Semangka Merah',
            'description' => 'Buah favorit pelepas dahaga.',
            'image_url' => 'https://images.unsplash.com/photo-1589593282270-4e582d92c733?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Tips Memilih',
            'is_active' => true,
        ]);

        // 29. Pepaya
        $p29 = Plant::create([
            'name' => 'Pepaya',
            'species' => 'Carica papaya',
            'family' => 'Caricaceae',
            'origin' => 'Amerika Tengah',
            'description' => 'Pohon buah tropis yang cepat berbuah.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '22-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Pastikan drainase baik.',
            'planted_at' => now()->subYear(),
        ]);

        ArTarget::create([
            'plant_id' => $p29->id,
            'title' => 'Pepaya California',
            'description' => 'Manis dan daging buah tebal.',
            'image_url' => 'https://images.unsplash.com/photo-1565551383569-8db2f2549a1d?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Manfaat Pepaya',
            'is_active' => true,
        ]);

        // 30. Pisang
        $p30 = Plant::create([
            'name' => 'Pisang',
            'species' => 'Musa',
            'family' => 'Musaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Tanaman buah tropis dengan banyak varietas.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '24-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Butuh air cukup dan tanah subur.',
            'planted_at' => now()->subYears(2),
        ]);

        ArTarget::create([
            'plant_id' => $p30->id,
            'title' => 'Pohon Pisang',
            'description' => 'Buah kaya potasium.',
            'image_url' => 'https://images.unsplash.com/photo-1481349518771-20055b2a7b24?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Pisang',
            'is_active' => true,
        ]);

        // 31. Mangga
        $p31 = Plant::create([
            'name' => 'Mangga',
            'species' => 'Mangifera indica',
            'family' => 'Anacardiaceae',
            'origin' => 'Asia Selatan',
            'description' => 'Pohon buah dengan rasa manis khas.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '24-35°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Perlu pemangkasan rutin.',
            'planted_at' => now()->subYears(3),
        ]);

        ArTarget::create([
            'plant_id' => $p31->id,
            'title' => 'Mangga Harum Manis',
            'description' => 'Buah tropis favorit banyak orang.',
            'image_url' => 'https://images.unsplash.com/photo-1591569420846-9538a7c64c7d?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Varietas Mangga',
            'is_active' => true,
        ]);

        // 32. Jeruk
        $p32 = Plant::create([
            'name' => 'Jeruk',
            'species' => 'Citrus sinensis',
            'family' => 'Rutaceae',
            'origin' => 'Asia',
            'description' => 'Pohon buah dengan rasa segar.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Waspadai hama kutu daun.',
            'planted_at' => now()->subYears(2),
        ]);

        ArTarget::create([
            'plant_id' => $p32->id,
            'title' => 'Jeruk Manis',
            'description' => 'Sumber Vitamin C alami.',
            'image_url' => 'https://images.unsplash.com/photo-1611171711791-b3484252e18ce?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Manfaat Jeruk',
            'is_active' => true,
        ]);

        // 33. Nanas
        $p33 = Plant::create([
            'name' => 'Nanas',
            'species' => 'Ananas comosus',
            'family' => 'Bromeliaceae',
            'origin' => 'Amerika Selatan',
            'description' => 'Tanaman buah tropis dengan rasa asam manis.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '23-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Tahan kekeringan ringan.',
            'planted_at' => now()->subMonths(18),
        ]);

        ArTarget::create([
            'plant_id' => $p33->id,
            'title' => 'Buah Nanas',
            'description' => 'Unik dengan mahkota daun.',
            'image_url' => 'https://images.unsplash.com/photo-1589482133581-22c668b4458b?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Cara Kupas',
            'is_active' => true,
        ]);

        // 34. Kopi
        $p34 = Plant::create([
            'name' => 'Kopi',
            'species' => 'Coffea arabica',
            'family' => 'Rubiaceae',
            'origin' => 'Afrika',
            'description' => 'Tanaman penghasil biji kopi.',
            'care_level' => 'medium',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '18-25°C',
            'category' => 'Tanaman Perkebunan',
            'notes' => 'Cocok di dataran tinggi.',
            'planted_at' => now()->subYears(3),
        ]);

        ArTarget::create([
            'plant_id' => $p34->id,
            'title' => 'Kopi Arabika',
            'description' => 'Biji kopi favorit dunia.',
            'image_url' => 'https://images.unsplash.com/photo-1524350876685-274059332603?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Sejarah Kopi',
            'is_active' => true,
        ]);

        // 35. Teh
        $p35 = Plant::create([
            'name' => 'Teh',
            'species' => 'Camellia sinensis',
            'family' => 'Theaceae',
            'origin' => 'Asia Timur',
            'description' => 'Tanaman daun untuk minuman teh.',
            'care_level' => 'medium',
            'sunlight' => 'partial_shade',
            'watering' => 'frequent',
            'temperature' => '18-25°C',
            'category' => 'Tanaman Perkebunan',
            'notes' => 'Perlu pemangkasan berkala.',
            'planted_at' => now()->subYears(4),
        ]);

        ArTarget::create([
            'plant_id' => $p35->id,
            'title' => 'Daun Teh',
            'description' => 'Pucuk daun pilihan untuk teh berkualitas.',
            'image_url' => 'https://images.unsplash.com/photo-1579471599813-f98246cb4d16?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Proses Teh',
            'is_active' => true,
        ]);

        // 36. Tebu
        $p36 = Plant::create([
            'name' => 'Tebu',
            'species' => 'Saccharum officinarum',
            'family' => 'Poaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Tanaman penghasil gula.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '24-34°C',
            'category' => 'Tanaman Perkebunan',
            'notes' => 'Butuh lahan luas.',
            'planted_at' => now()->subMonths(14),
        ]);

        ArTarget::create([
            'plant_id' => $p36->id,
            'title' => 'Tebu Manis',
            'description' => 'Sumber utama gula pasir.',
            'image_url' => 'https://images.unsplash.com/photo-1596707328634-110f089602e1?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Proses Gula',
            'is_active' => true,
        ]);

        // 37. Kelapa
        $p37 = Plant::create([
            'name' => 'Kelapa',
            'species' => 'Cocos nucifera',
            'family' => 'Arecaceae',
            'origin' => 'Asia Tropis',
            'description' => 'Pohon serbaguna di daerah tropis.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '25-35°C',
            'category' => 'Tanaman Perkebunan',
            'notes' => 'Tahan salinitas.',
            'planted_at' => now()->subYears(5),
        ]);

        ArTarget::create([
            'plant_id' => $p37->id,
            'title' => 'Pohon Kelapa',
            'description' => 'Pohon kehidupan dengan sejuta manfaat.',
            'image_url' => 'https://images.unsplash.com/photo-1588612159089-8d7d9bdc5fc1?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Manfaat Kelapa',
            'is_active' => true,
        ]);

        // 38. Aren
        $p38 = Plant::create([
            'name' => 'Aren',
            'species' => 'Arenga pinnata',
            'family' => 'Arecaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Penghasil gula aren dan kolang-kaling.',
            'care_level' => 'medium',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '22-32°C',
            'category' => 'Tanaman Perkebunan',
            'notes' => 'Tumbuh baik di lereng.',
            'planted_at' => now()->subYears(6),
        ]);

        ArTarget::create([
            'plant_id' => $p38->id,
            'title' => 'Pohon Aren',
            'description' => 'Penghasil nira untuk gula merah.',
            'image_url' => 'https://images.unsplash.com/photo-1598886364121-a3f8c8541c4f?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Gula Aren',
            'is_active' => true,
        ]);

        // 39. Kunyit
        $p39 = Plant::create([
            'name' => 'Kunyit',
            'species' => 'Curcuma longa',
            'family' => 'Zingiberaceae',
            'origin' => 'Asia Selatan',
            'description' => 'Rimpang bumbu dan obat tradisional.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Obat',
            'notes' => 'Panen setelah daun mengering.',
            'planted_at' => now()->subMonths(8),
        ]);

        ArTarget::create([
            'plant_id' => $p39->id,
            'title' => 'Kunyit Kuning',
            'description' => 'Pewarna alami dan obat herbal.',
            'image_url' => 'https://images.unsplash.com/photo-1627964408930-4fdcb2316687?auto=format&fit=crop&w=800&q=80',
            'cta_link' => '#',
            'cta_text' => 'Manfaat Kunyit',
            'is_active' => true,
        ]);

        // 40. Lengkuas
        $p40 = Plant::create([
            'name' => 'Lengkuas',
            'species' => 'Alpinia galanga',
            'family' => 'Zingiberaceae',
            'origin' => 'Asia Tenggara',
            'description' => 'Bumbu dapur khas masakan Asia.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '22-30°C',
            'category' => 'Tanaman Obat',
            'notes' => 'Rimpang tumbuh menyebar.',
            'planted_at' => now()->subMonths(7),
        ]);

        ArTarget::create([
            'plant_id' => $p40->id,
            'title' => 'Lengkuas',
            'description' => 'Aroma segar untuk rendang dan soto.',
            'image_url' => 'https://images.unsplash.com/photo-1615485500704-8e99099928b3?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Lengkuas',
            'is_active' => true,
        ]);

        // 41. Temulawak
        $p41 = Plant::create([
            'name' => 'Temulawak',
            'species' => 'Curcuma xanthorrhiza',
            'family' => 'Zingiberaceae',
            'origin' => 'Indonesia',
            'description' => 'Tanaman herbal khas Indonesia.',
            'care_level' => 'easy',
            'sunlight' => 'partial_shade',
            'watering' => 'moderate',
            'temperature' => '22-30°C',
            'category' => 'Tanaman Obat',
            'notes' => 'Digunakan untuk jamu.',
            'planted_at' => now()->subMonths(9),
        ]);

        ArTarget::create([
            'plant_id' => $p41->id,
            'title' => 'Temulawak',
            'description' => 'Raja tanaman obat Indonesia.',
            'image_url' => 'https://images.unsplash.com/photo-1627964408930-4fdcb2316687?auto=format&fit=crop&w=800&q=80',
            'cta_link' => '#',
            'cta_text' => 'Manfaat Jamu',
            'is_active' => true,
        ]);

        // 42. Jambu Biji
        $p42 = Plant::create([
            'name' => 'Jambu Biji',
            'species' => 'Psidium guajava',
            'family' => 'Myrtaceae',
            'origin' => 'Amerika Tropis',
            'description' => 'Buah kaya vitamin C.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '23-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Pemangkasan meningkatkan hasil.',
            'planted_at' => now()->subYears(2),
        ]);

        ArTarget::create([
            'plant_id' => $p42->id,
            'title' => 'Jambu Biji Merah',
            'description' => 'Kaya vitamin C dan antioksidan.',
            'image_url' => 'https://images.unsplash.com/photo-1536511132770-e5058c7e8c46?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Khasiat Jambu',
            'is_active' => true,
        ]);

        // 43. Sirsak
        $p43 = Plant::create([
            'name' => 'Sirsak',
            'species' => 'Annona muricata',
            'family' => 'Annonaceae',
            'origin' => 'Amerika Tropis',
            'description' => 'Buah tropis dengan rasa asam manis.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '24-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Butuh ruang tumbuh luas.',
            'planted_at' => now()->subYears(3),
        ]);

        ArTarget::create([
            'plant_id' => $p43->id,
            'title' => 'Buah Sirsak',
            'description' => 'Rasa asam manis yang menyegarkan.',
            'image_url' => 'https://images.unsplash.com/photo-1518175510006-039c05421c9b?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Sirsak',
            'is_active' => true,
        ]);

        // 44. Alpukat
        $p44 = Plant::create([
            'name' => 'Alpukat',
            'species' => 'Persea americana',
            'family' => 'Lauraceae',
            'origin' => 'Amerika Tengah',
            'description' => 'Buah kaya lemak sehat.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Perlu waktu lama untuk berbuah.',
            'planted_at' => now()->subYears(4),
        ]);

        ArTarget::create([
            'plant_id' => $p44->id,
            'title' => 'Alpukat Mentega',
            'description' => 'Daging buah tebal dan legit.',
            'image_url' => 'https://images.unsplash.com/photo-1581335359419-5a08905391c0?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Tips Memilih',
            'is_active' => true,
        ]);

        // 45. Delima
        $p45 = Plant::create([
            'name' => 'Delima',
            'species' => 'Punica granatum',
            'family' => 'Lythraceae',
            'origin' => 'Asia Barat',
            'description' => 'Buah dengan biji merah kaya antioksidan.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '18-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Tahan kondisi kering.',
            'planted_at' => now()->subYears(3),
        ]);

        ArTarget::create([
            'plant_id' => $p45->id,
            'title' => 'Buah Delima',
            'description' => 'Superfood kaya antioksidan.',
            'image_url' => 'https://images.unsplash.com/photo-1541334237145-c3f25492d54e?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Manfaat Delima',
            'is_active' => true,
        ]);

        // 46. Markisa
        $p46 = Plant::create([
            'name' => 'Markisa',
            'species' => 'Passiflora edulis',
            'family' => 'Passifloraceae',
            'origin' => 'Amerika Selatan',
            'description' => 'Tanaman rambat penghasil buah asam segar.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Butuh rambatan kuat.',
            'planted_at' => now()->subMonths(9),
        ]);

        ArTarget::create([
            'plant_id' => $p46->id,
            'title' => 'Markisa',
            'description' => 'Sirup alami yang menyegarkan.',
            'image_url' => 'https://images.unsplash.com/photo-1519623277317-a16223537eeb?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Resep Sirup',
            'is_active' => true,
        ]);

        // 47. Labu
        $p47 = Plant::create([
            'name' => 'Labu',
            'species' => 'Cucurbita',
            'family' => 'Cucurbitaceae',
            'origin' => 'Amerika',
            'description' => 'Tanaman buah untuk sayur dan manisan.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'frequent',
            'temperature' => '22-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Butuh ruang menjalar.',
            'planted_at' => now()->subMonths(2),
        ]);

        ArTarget::create([
            'plant_id' => $p47->id,
            'title' => 'Labu Kuning',
            'description' => 'Ideal untuk kolak dan sup.',
            'image_url' => 'https://images.unsplash.com/photo-1570586437263-160f0d911467?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Resep Kolak',
            'is_active' => true,
        ]);

        // 48. Kacang Panjang
        $p48 = Plant::create([
            'name' => 'Kacang Panjang',
            'species' => 'Vigna unguiculata',
            'family' => 'Fabaceae',
            'origin' => 'Afrika',
            'description' => 'Sayuran polong panjang.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '22-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Butuh rambatan.',
            'planted_at' => now()->subDays(30),
        ]);

        ArTarget::create([
            'plant_id' => $p48->id,
            'title' => 'Kacang Panjang',
            'description' => 'Sayur wajib untuk lotek dan gado-gado.',
            'image_url' => 'https://images.unsplash.com/photo-1567306226416-28f0efdc88ce?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Info Gizi',
            'is_active' => true,
        ]);

        // 49. Kedelai
        $p49 = Plant::create([
            'name' => 'Kedelai',
            'species' => 'Glycine max',
            'family' => 'Fabaceae',
            'origin' => 'Asia Timur',
            'description' => 'Bahan dasar tempe dan tahu.',
            'care_level' => 'medium',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '20-30°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Panen saat polong menguning.',
            'planted_at' => now()->subMonths(3),
        ]);

        ArTarget::create([
            'plant_id' => $p49->id,
            'title' => 'Kedelai',
            'description' => 'Sumber protein nabati utama.',
            'image_url' => 'https://images.unsplash.com/photo-1615484477778-ca3b77940c25?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Pembuatan Tempe',
            'is_active' => true,
        ]);

        // 50. Jagung
        $p50 = Plant::create([
            'name' => 'Jagung',
            'species' => 'Zea mays',
            'family' => 'Poaceae',
            'origin' => 'Amerika',
            'description' => 'Tanaman pangan biji-bijian.',
            'care_level' => 'easy',
            'sunlight' => 'full_sun',
            'watering' => 'moderate',
            'temperature' => '22-32°C',
            'category' => 'Tanaman Pangan',
            'notes' => 'Tanam berkelompok untuk penyerbukan.',
            'planted_at' => now()->subMonths(2),
        ]);

        ArTarget::create([
            'plant_id' => $p50->id,
            'title' => 'Jagung Manis',
            'description' => 'Enak dibakar atau direbus.',
            'image_url' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?auto=format&fit=crop&q=80&w=800',
            'cta_link' => '#',
            'cta_text' => 'Resep Jagung',
            'is_active' => true,
        ]);
    }
}
