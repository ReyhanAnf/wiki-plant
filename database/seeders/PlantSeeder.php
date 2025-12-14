<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plant;
use App\Models\ArTarget;

class PlantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Tomat
        $tomato = Plant::create([
            'name' => 'Tomat Ceri',
            'species' => 'Solanum lycopersicum var. cerasiforme',
            'planted_at' => now()->subDays(30),
        ]);

        ArTarget::create([
            'plant_id' => $tomato->id,
            'title' => 'Tomat Ceri di Kebun',
            'description' => '<p><strong>Tips Rawat:</strong> Siram setiap pagi dan berikan pupuk kandang setiap 2 minggu.</p>',
            'image_url' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?auto=format&fit=crop&w=800&q=80',
            'cta_link' => 'https://en.wikipedia.org/wiki/Cherry_tomato',
            'cta_text' => 'Baca Selengkapnya',
            'is_active' => true,
        ]);

        // 2. Cabai Rawit
        $chili = Plant::create([
            'name' => 'Cabai Rawit',
            'species' => 'Capsicum frutescens',
            'planted_at' => now()->subDays(45),
        ]);

        ArTarget::create([
            'plant_id' => $chili->id,
            'title' => 'Cabai Rawit Merah',
            'description' => 'Cabai rawit membutuhkan sinar matahari penuh. Hati-hati hama kutu putih.',
            'image_url' => 'https://images.unsplash.com/photo-1588252303782-cb80119abd6d?auto=format&fit=crop&w=800&q=80',
            'cta_link' => 'https://id.wikipedia.org/wiki/Cabai_rawit',
            'cta_text' => 'Info Spesies',
            'is_active' => true,
        ]);

        // 3. Lidah Buaya (No AR Target initially to test specific logic)
        Plant::create([
            'name' => 'Lidah Buaya',
            'species' => 'Aloe Vera',
            'planted_at' => now()->subDays(10),
        ]);

        // 4. Monstera
        $monstera = Plant::create([
             'name' => 'Monstera Deliciosa',
             'species' => 'Monstera deliciosa',
             'planted_at' => now()->subMonths(6),
        ]);

        ArTarget::create([
            'plant_id' => $monstera->id,
            'title' => 'Monstera King',
            'description' => 'Jaga kelembapan tanah, jangan biarkan kering total. Semprot daun agar mengkilap.',
            'image_url' => 'https://images.unsplash.com/photo-1614594975525-e45190c55d0b?auto=format&fit=crop&w=800&q=80',
            'cta_link' => '#',
            'cta_text' => 'Lihat Galeri',
            'is_active' => true,
        ]);
    }
}
