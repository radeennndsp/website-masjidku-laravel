<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MosqueProfile;

class MosqueProfileController extends Controller
{
    public function index()
    {
        $profile = MosqueProfile::where('is_active', true)->first();
        return view('profile.index', compact('profile'));
    }

    public function history()
    {
        $profile = MosqueProfile::where('is_active', true)->first();
        return view('profile.history', compact('profile'));
    }

    public function visionMission()
    {
        $profile = MosqueProfile::where('is_active', true)->first();
        return view('profile.vision-mission', compact('profile'));
    }

    public function structure()
    {
        $profile = MosqueProfile::where('is_active', true)->first();
        return view('profile.structure', compact('profile'));
    }

    public function facilities()
    {
        $profile = MosqueProfile::where('is_active', true)->first();
        return view('profile.facilities', compact('profile'));
    }
}
