<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipPlan;
use App\Models\MembershipBenefit;
use Illuminate\Support\Str;

class MembershipSeeder extends Seeder
{
    public function run(): void
    {
        $plan = MembershipPlan::create([
            'name' => 'Passport Persib',
            'slug' => Str::slug('Passport Persib'),
            'title' => 'JADI LEBIH DEKAT, KARENA LEBIH BANYAK MANFAAT',
            'subtitle' => 'Berlangganan dan dapatkan akses ke konten eksklusif, diskon, ekstra poin, dan manfaat menarik lainnya.',
            'price' => 5500000,
            'buy_link' => '/membership/beli',
            'learn_more_link' => '/membership/info',
            'is_active' => true
        ]);

        $benefits = [
            'Prioritas pembelian saham PERSIB.',
            'Passport Persib Book & Digital',
            'Legacy Wall.',
            'Welcome Box Exclusive',
            'Bebas ongkir saat belanja di Persib Store.',
            'Diskon 20% untuk semua merchandise resmi.',
            'Hadiah Spesial di setiap anniversary kepemilikan.',
            'Kejutan ulang tahun eksklusif.',
            'Akses ke konten eksklusif.',
            '2x Persib Points.',
            'Voting interaktif seperti Man of the Match',
            'Akses ke event eksklusif seperti tiket awal & tur stadion.'
        ];

        foreach ($benefits as $index => $benefit) {
            MembershipBenefit::create([
                'membership_plan_id' => $plan->id,
                'benefit' => $benefit,
                'order' => $index + 1
            ]);
        }
    }
}
