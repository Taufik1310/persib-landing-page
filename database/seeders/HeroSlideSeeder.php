<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;
use Carbon\Carbon;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'category' => 'NEWS',
                'title' => 'DEMI PIALA DUNIA, PUTROS RELAKAN WAKTU LIBURAN',
                'description' => 'Frans Putros siap memmenuhi panggilan Tim Nasional Irak',
                'date' => Carbon::parse('2026-03-19 09:15'),
                'image' => 'images/hero/hero-1.jpg',
                'link' => '/berita/putros-piala-dunia',
                'order' => 1,
                'is_active' => true
            ],
            [
                'category' => 'MATCH',
                'title' => 'PERSIB VS PERSIJA: DUEL KLASIK YANG DINANTI',
                'description' => 'Pertandingan panas di Stadion Si Jalak Harupat',
                'date' => Carbon::parse('2026-03-20 15:30'),
                'image' => 'images/hero/hero-2.jpg',
                'link' => '/berita/persib-vs-persija',
                'order' => 2,
                'is_active' => true
            ],
            [
                'category' => 'TRANSFER',
                'title' => 'DATANGKAN BOMBER BARU DARI BRASIL',
                'description' => 'Persib resmi rekrut striker berkualitas internasional',
                'date' => Carbon::parse('2026-03-18 12:00'),
                'image' => 'images/hero/hero-3.jpg',
                'link' => '/berita/bomber-brasil',
                'order' => 3,
                'is_active' => true
            ]
        ];

        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }
    }
}
