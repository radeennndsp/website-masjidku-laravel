<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\PrayerTime;

class EventController extends Controller
{
    public function schedule()
    {
        $todayPrayerTime = PrayerTime::today()->first();
        $weekPrayerTimes = PrayerTime::currentWeek()->orderBy('date')->get();
        $upcomingEvents = Event::published()->upcoming()->thisWeek()->orderBy('start_datetime')->get();

        return view('schedule.index', compact('todayPrayerTime', 'weekPrayerTimes', 'upcomingEvents'));
    }

    public function prayerTimes()
    {
        $todayPrayerTime = PrayerTime::today()->first();
        $weekPrayerTimes = PrayerTime::currentWeek()->orderBy('date')->get();

        return view('schedule.prayer', compact('todayPrayerTime', 'weekPrayerTimes'));
    }

    public function kajian()
    {
        $kajianEvents = Event::published()
            ->upcoming()
            ->byType('kajian')
            ->orWhere('type', 'pengajian')
            ->orderBy('start_datetime')
            ->paginate(12);

        return view('schedule.kajian', compact('kajianEvents'));
    }

    public function events()
    {
        $events = Event::published()
            ->upcoming()
            ->orderBy('start_datetime')
            ->paginate(12);

        return view('schedule.events', compact('events'));
    }

    public function show(Event $event)
    {
        return view('schedule.show', compact('event'));
    }
}
