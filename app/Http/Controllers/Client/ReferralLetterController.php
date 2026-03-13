<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ReferralLetter;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReferralLetterController extends Controller
{
    public function index()
    {
        $referrals = ReferralLetter::where('client_id', Auth::id())
            ->with('professional')
            ->latest()
            ->paginate(10);

        return view('client.referrals.index', compact('referrals'));
    }

    public function download(ReferralLetter $referralLetter)
    {
        if ($referralLetter->client_id !== Auth::id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('client.referrals.download', compact('referralLetter'));
        return $pdf->download('Surat-Rujukan-' . $referralLetter->created_at->format('Ymd') . '.pdf');
    }
}