<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Donation;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $donations = [
            [
                'donor_name' => 'Ahmad Ridwan',
                'donor_email' => 'ahmad.ridwan@email.com',
                'donor_phone' => '08123456789',
                'type' => 'infaq',
                'category' => null,
                'amount' => 500000,
                'payment_method' => 'Transfer Bank',
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)) . '-' . time(),
                'status' => 'completed',
                'is_anonymous' => false,
                'message' => 'Semoga bermanfaat untuk kegiatan masjid',
                'purpose' => 'Infaq umum untuk operasional masjid',
                'paid_at' => Carbon::now()->subDays(1)
            ],
            [
                'donor_name' => null,
                'donor_email' => null,
                'donor_phone' => null,
                'type' => 'zakat',
                'category' => 'mal',
                'amount' => 2500000,
                'payment_method' => 'Cash',
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)) . '-' . time(),
                'status' => 'completed',
                'is_anonymous' => true,
                'purpose' => 'Zakat mal untuk fakir miskin',
                'paid_at' => Carbon::now()->subDays(3)
            ],
            [
                'donor_name' => 'Siti Fatimah',
                'donor_email' => 'siti.fatimah@email.com',
                'donor_phone' => '08567890123',
                'type' => 'sedekah',
                'category' => null,
                'amount' => 200000,
                'payment_method' => 'E-Wallet',
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)) . '-' . time(),
                'status' => 'completed',
                'is_anonymous' => false,
                'message' => 'Untuk anak yatim',
                'purpose' => 'Bantuan anak yatim',
                'paid_at' => Carbon::now()->subDays(2)
            ],
            [
                'donor_name' => 'Muhammad Hakim',
                'donor_email' => 'm.hakim@email.com',
                'donor_phone' => '08234567890',
                'type' => 'wakaf',
                'category' => null,
                'amount' => 10000000,
                'payment_method' => 'Transfer Bank',
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)) . '-' . time(),
                'status' => 'completed',
                'is_anonymous' => false,
                'message' => 'Wakaf untuk pembangunan fasilitas masjid',
                'purpose' => 'Wakaf pembangunan mushola anak',
                'paid_at' => Carbon::now()->subWeek()
            ],
            [
                'donor_name' => 'Keluarga Besar Santoso',
                'donor_email' => 'keluarga.santoso@email.com',
                'donor_phone' => '08345678901',
                'type' => 'infaq',
                'category' => null,
                'amount' => 1000000,
                'payment_method' => 'Transfer Bank',
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)) . '-' . time(),
                'status' => 'completed',
                'is_anonymous' => false,
                'message' => 'Infaq dari keluarga besar untuk kemajuan masjid',
                'purpose' => 'Infaq pembangunan',
                'paid_at' => Carbon::now()->subDays(5)
            ]
        ];

        foreach ($donations as $donation) {
            Donation::create($donation);
        }

        for ($i = 0; $i < 50; $i++) {
            $isAnonymous = rand(0, 1) === 1;
            $types = ['infaq', 'sedekah', 'zakat'];
            $type = $types[array_rand($types)];
            $categories = $type === 'zakat' ? ['fitrah', 'mal', 'penghasilan'] : [null];

            Donation::create([
                'donor_name' => $isAnonymous ? null : fake()->name(),
                'donor_email' => $isAnonymous ? null : fake()->email(),
                'donor_phone' => $isAnonymous ? null : fake()->phoneNumber(),
                'type' => $type,
                'category' => $categories[array_rand($categories)],
                'amount' => rand(50000, 5000000),
                'payment_method' => ['Transfer Bank', 'Cash', 'E-Wallet'][rand(0, 2)],
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)) . '-' . time() . $i,
                'status' => 'completed',
                'is_anonymous' => $isAnonymous,
                'message' => rand(0, 1) ? fake()->sentence() : null,
                'purpose' => ['Infaq umum', 'Bantuan dhuafa', 'Pembangunan masjid', 'Kegiatan sosial'][rand(0, 3)],
                'paid_at' => Carbon::now()->subDays(rand(1, 30))
            ]);
        }
    }
}
