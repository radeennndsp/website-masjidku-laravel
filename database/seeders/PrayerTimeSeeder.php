<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PrayerTime;
use Carbon\Carbon;

class PrayerTimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(30);

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $hijriDate = $this->getHijriDate($date);

            PrayerTime::create([
                'date' => $date->format('Y-m-d'),
                'fajr' => $this->calculatePrayerTime($date, 'fajr'),
                'dhuhr' => $this->calculatePrayerTime($date, 'dhuhr'),
                'asr' => $this->calculatePrayerTime($date, 'asr'),
                'maghrib' => $this->calculatePrayerTime($date, 'maghrib'),
                'isha' => $this->calculatePrayerTime($date, 'isha'),
                'sunrise' => $this->calculatePrayerTime($date, 'sunrise'),
                'hijri_date' => $hijriDate,
                'latitude' => -6.200000,
                'longitude' => 106.816666
            ]);
        }
    }

    private function calculatePrayerTime(Carbon $date, string $prayer): string
    {
        $baseTimes = [
            'fajr' => '04:45',
            'sunrise' => '06:00',
            'dhuhr' => '12:05',
            'asr' => '15:20',
            'maghrib' => '18:15',
            'isha' => '19:30'
        ];

        $baseTime = Carbon::createFromFormat('H:i', $baseTimes[$prayer]);

        $variation = rand(-5, 5);
        $finalTime = $baseTime->addMinutes($variation);

        return $finalTime->format('H:i:s');
    }

    private function getHijriDate(Carbon $date): string
    {
        $hijriMonths = [
            1 => 'Muharram', 2 => 'Safar', 3 => 'Rabiul Awal', 4 => 'Rabiul Akhir',
            5 => 'Jumadil Awal', 6 => 'Jumadil Akhir', 7 => 'Rajab', 8 => 'Syaban',
            9 => 'Ramadhan', 10 => 'Syawal', 11 => 'Dzulqaidah', 12 => 'Dzulhijjah'
        ];

        $daysDiff = $date->diffInDays(Carbon::create(2024, 1, 1));
        $hijriDay = ($daysDiff % 29) + 1;
        $hijriMonth = (($daysDiff / 29) % 12) + 1;
        $hijriYear = 1445 + intval($daysDiff / (29 * 12));

        $monthKey = max(1, min(12, intval($hijriMonth)));

        return sprintf('%d %s %d H', $hijriDay, $hijriMonths[$monthKey], $hijriYear);
    }
}
