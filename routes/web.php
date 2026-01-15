<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MosqueProfileController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\SettingsController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('profil')->group(function () {
    Route::get('/', [MosqueProfileController::class, 'index'])->name('profile.index');
    Route::get('/sejarah', [MosqueProfileController::class, 'history'])->name('profile.history');
    Route::get('/visi-misi', [MosqueProfileController::class, 'visionMission'])->name('profile.vision-mission');
    Route::get('/struktur', [MosqueProfileController::class, 'structure'])->name('profile.structure');
    Route::get('/fasilitas', [MosqueProfileController::class, 'facilities'])->name('profile.facilities');
});

Route::prefix('jadwal')->group(function () {
    Route::get('/', [EventController::class, 'schedule'])->name('schedule.index');
    Route::get('/sholat', [EventController::class, 'prayerTimes'])->name('schedule.prayer');
    Route::get('/kajian', [EventController::class, 'kajian'])->name('schedule.kajian');
    Route::get('/event', [EventController::class, 'events'])->name('schedule.events');
});

Route::prefix('program')->group(function () {
    Route::get('/', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/pendidikan', [ProgramController::class, 'education'])->name('programs.education');
    Route::get('/sosial', [ProgramController::class, 'social'])->name('programs.social');
    Route::get('/layanan', [ProgramController::class, 'services'])->name('programs.services');
    Route::get('/{program}', [ProgramController::class, 'show'])->name('programs.show');
});

Route::prefix('informasi')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman', [AnnouncementController::class, 'announcements'])->name('announcements.list');
    Route::get('/berita', [AnnouncementController::class, 'news'])->name('announcements.news');
    Route::get('/artikel', [AnnouncementController::class, 'articles'])->name('announcements.articles');
    Route::get('/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
});

Route::prefix('donasi')->group(function () {
    Route::get('/', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/infaq', [DonationController::class, 'infaq'])->name('donations.infaq');
    Route::get('/zakat', [DonationController::class, 'zakat'])->name('donations.zakat');
    Route::get('/wakaf', [DonationController::class, 'wakaf'])->name('donations.wakaf');
    Route::post('/donate', [DonationController::class, 'store'])->name('donations.store');
    Route::get('/laporan', [DonationController::class, 'report'])->name('donations.report');
});

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::prefix('pengaturan')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/umum', [SettingsController::class, 'general'])->name('settings.general');
    Route::get('/tampilan', [SettingsController::class, 'display'])->name('settings.display');
    Route::get('/notifikasi', [SettingsController::class, 'notifications'])->name('settings.notifications');
});
