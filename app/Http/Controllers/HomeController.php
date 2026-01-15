<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrayerTime;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Program;
use App\Models\Donation;
use App\Models\MosqueProfile;

class HomeController extends Controller
{
    public function index()
    {
        $mosqueProfile = MosqueProfile::where('is_active', true)->first();
        $todayPrayerTime = PrayerTime::today()->first();
        $urgentAnnouncements = Announcement::active()
            ->published()
            ->urgent()
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        $featuredAnnouncements = Announcement::active()
            ->published()
            ->featured()
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get();

        $upcomingEvents = Event::published()
            ->upcoming()
            ->thisWeek()
            ->orderBy('start_datetime')
            ->take(4)
            ->get();

        $featuredPrograms = Program::active()
            ->featured()
            ->take(3)
            ->get();

        $monthlyDonations = Donation::completed()
            ->thisMonth()
            ->sum('amount');

        $yearlyDonations = Donation::completed()
            ->thisYear()
            ->sum('amount');

        return view('home', compact(
            'mosqueProfile',
            'todayPrayerTime',
            'urgentAnnouncements',
            'featuredAnnouncements',
            'upcomingEvents',
            'featuredPrograms',
            'monthlyDonations',
            'yearlyDonations'
        ));
    }
}
