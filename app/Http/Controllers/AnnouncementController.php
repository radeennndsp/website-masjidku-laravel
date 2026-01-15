<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $featuredAnnouncements = Announcement::active()->published()->featured()->orderBy('published_at', 'desc')->take(6)->get();
        $urgentAnnouncements = Announcement::active()->published()->urgent()->orderBy('published_at', 'desc')->take(3)->get();
        $recentAnnouncements = Announcement::active()->published()->orderBy('published_at', 'desc')->take(10)->get();

        return view('announcements.index', compact('featuredAnnouncements', 'urgentAnnouncements', 'recentAnnouncements'));
    }

    public function announcements()
    {
        $announcements = Announcement::active()
            ->published()
            ->where('type', 'general')
            ->orderBy('published_at', 'desc')
            ->paginate(15);

        return view('announcements.list', compact('announcements'));
    }

    public function news()
    {
        $news = Announcement::active()
            ->published()
            ->where('type', 'event')
            ->orderBy('published_at', 'desc')
            ->paginate(15);

        return view('announcements.news', compact('news'));
    }

    public function articles()
    {
        $articles = Announcement::active()
            ->published()
            ->orderBy('published_at', 'desc')
            ->paginate(15);

        return view('announcements.articles', compact('articles'));
    }

    public function show(Announcement $announcement)
    {
        $relatedAnnouncements = Announcement::active()
            ->published()
            ->where('type', $announcement->type)
            ->where('id', '!=', $announcement->id)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('announcements.show', compact('announcement', 'relatedAnnouncements'));
    }
}
