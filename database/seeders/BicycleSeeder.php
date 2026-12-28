<?php

namespace Database\Seeders;

use App\Models\Bicycle;
use Illuminate\Database\Seeder;

class BicycleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bicycles = [
            [
                'name' => 'Kayu Trail 29',
                'name_en' => 'Kayu Trail 29',
                'brand' => 'Kayu Works',
                'category' => 'mountain',
                'price' => 2890.00,
                'description' => 'Basikal gunung lasak dengan rangka aluminium ringan, suspensi depan 120mm, dan gear 12-speed. Dibina untuk denai hutan dan laluan berbatu.',
                'description_en' => 'A rugged mountain bike with a lightweight aluminium frame, 120mm front suspension, and 12-speed drivetrain. Built for forest trails and rocky paths.',
                'image_url' => 'https://images.unsplash.com/photo-1576435728678-68d0fbf94e91?q=80&w=1200&auto=format&fit=crop',
                'accent_color' => '#2f6f4e',
                'stock' => 6,
                'featured' => true,
            ],
            [
                'name' => 'Kota Glide 7',
                'name_en' => 'City Glide 7',
                'brand' => 'Kayu Works',
                'category' => 'city',
                'price' => 1590.00,
                'description' => 'Basikal bandar yang selesa untuk ulang-alik harian. Dilengkapi bakul depan, lampu LED, dan tempat duduk ergonomik.',
                'description_en' => 'A comfortable city bike for daily commuting, complete with a front basket, LED lights, and an ergonomic saddle.',
                'image_url' => 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?q=80&w=1200&auto=format&fit=crop',
                'accent_color' => '#c76b2a',
                'stock' => 12,
                'featured' => true,
            ],
            [
                'name' => 'Pacu Road R1',
                'name_en' => 'Pace Road R1',
                'brand' => 'Veloce',
                'category' => 'road',
                'price' => 3450.00,
                'description' => 'Basikal jalan raya ringan dengan rangka karbon, tayar 700c, dan pemindahan gear yang licin. Untuk penunggang yang suka kelajuan.',
                'description_en' => 'A lightweight road bike with a carbon frame, 700c tyres, and smooth shifting. Made for riders who love speed.',
                'image_url' => 'https://images.unsplash.com/photo-1532298229144-0ec0c57515c7?q=80&w=1200&auto=format&fit=crop',
                'accent_color' => '#1f5f8b',
                'stock' => 4,
                'featured' => true,
            ],
            [
                'name' => 'Riuh Kids 16',
                'name_en' => 'Breeze Kids 16',
                'brand' => 'Kayu Works',
                'category' => 'kids',
                'price' => 690.00,
                'description' => 'Basikal kanak-kanak bersaiz 16 inci dengan roda sokongan boleh tanggal, brek mudah, dan warna ceria yang tahan lasak.',
                'description_en' => 'A 16-inch kids bike with removable training wheels, easy-reach brakes, and cheerful, durable finishes.',
                'image_url' => 'https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?q=80&w=1200&auto=format&fit=crop',
                'accent_color' => '#d4a017',
                'stock' => 15,
                'featured' => false,
            ],
            [
                'name' => 'Arus E-Commute',
                'name_en' => 'Current E-Commute',
                'brand' => 'Volta',
                'category' => 'electric',
                'price' => 4980.00,
                'description' => 'Basikal elektrik dengan jarak sehingga 60km, bateri boleh tanggal, dan motor senyap. Pilihan pintar untuk bandar moden.',
                'description_en' => 'An electric bike with up to 60km range, a removable battery, and a quiet motor. A smart choice for the modern city.',
                'image_url' => 'https://images.unsplash.com/photo-1593764592116-bfb2a97c642a?q=80&w=1200&auto=format&fit=crop',
                'accent_color' => '#3a7d7c',
                'stock' => 5,
                'featured' => false,
            ],
            [
                'name' => 'Santai Cruiser',
                'name_en' => 'Leisure Cruiser',
                'brand' => 'Pantai Co.',
                'category' => 'city',
                'price' => 1290.00,
                'description' => 'Basikal cruiser bergaya retro untuk tunggangan santai di tepi pantai atau taman. Rangka keluli kukuh dan tempat duduk lebar.',
                'description_en' => 'A retro-styled cruiser for relaxed rides along the beach or through the park. Sturdy steel frame and a wide, plush saddle.',
                'image_url' => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?q=80&w=1200&auto=format&fit=crop',
                'accent_color' => '#b85c5c',
                'stock' => 8,
                'featured' => false,
            ],
        ];

        foreach ($bicycles as $bicycle) {
            Bicycle::query()->updateOrCreate(
                ['name' => $bicycle['name']],
                $bicycle
            );
        }
    }
}
