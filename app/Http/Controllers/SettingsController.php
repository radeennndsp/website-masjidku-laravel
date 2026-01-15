<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'title' => 'Pengaturan'
        ]);
    }

    public function general()
    {
        return view('settings.general', [
            'title' => 'Pengaturan Umum'
        ]);
    }

    public function display()
    {
        return view('settings.display', [
            'title' => 'Pengaturan Tampilan'
        ]);
    }

    public function notifications()
    {
        return view('settings.notifications', [
            'title' => 'Pengaturan Notifikasi'
        ]);
    }
}
