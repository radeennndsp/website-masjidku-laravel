<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function index()
    {
        $monthlyDonations = Donation::completed()->thisMonth()->sum('amount');
        $yearlyDonations = Donation::completed()->thisYear()->sum('amount');
        $totalDonors = Donation::completed()->distinct('donor_email')->count('donor_email');

        $recentDonations = Donation::completed()
            ->orderBy('paid_at', 'desc')
            ->take(10)
            ->get();

        return view('donations.index', compact('monthlyDonations', 'yearlyDonations', 'totalDonors', 'recentDonations'));
    }

    public function infaq()
    {
        return view('donations.infaq');
    }

    public function zakat()
    {
        return view('donations.zakat');
    }

    public function wakaf()
    {
        return view('donations.wakaf');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'donor_name' => 'nullable|string|max:255',
            'donor_email' => 'nullable|email|max:255',
            'donor_phone' => 'nullable|string|max:20',
            'type' => 'required|in:infaq,sedekah,zakat,wakaf',
            'category' => 'nullable|in:fitrah,mal,penghasilan,emas,perak,dagang,pertanian',
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|string|max:50',
            'is_anonymous' => 'boolean',
            'message' => 'nullable|string|max:1000',
            'purpose' => 'nullable|string|max:500',
        ]);

        $validatedData['transaction_id'] = 'TXN-' . strtoupper(Str::random(10)) . '-' . time();
        $validatedData['status'] = 'pending';

        $donation = Donation::create($validatedData);

        return redirect()->route('donations.index')
            ->with('success', 'Terima kasih atas donasi Anda. ID Transaksi: ' . $donation->transaction_id);
    }

    public function report()
    {
        $monthlyReport = Donation::completed()
            ->thisMonth()
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('type')
            ->get();

        $yearlyReport = Donation::completed()
            ->thisYear()
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('type')
            ->get();

        $monthlyTotal = Donation::completed()->thisMonth()->sum('amount');
        $yearlyTotal = Donation::completed()->thisYear()->sum('amount');

        return view('donations.report', compact('monthlyReport', 'yearlyReport', 'monthlyTotal', 'yearlyTotal'));
    }
}
