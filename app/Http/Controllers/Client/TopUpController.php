<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Notifications\TopUpSuccessNotification;
use App\Models\TopUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class TopUpController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $balance = $user->clientProfile->saldo_dompet ?? 0;
        $topups = TopUp::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'topups_page');

        // Ambil riwayat pembayaran konsultasi (status selain awaiting_payment dan cancelled)
        $consultationPayments = Appointment::where('client_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->with(['professional.professionalProfile'])
            ->orderBy('updated_at', 'desc')
            ->paginate(5, ['*'], 'payments_page');

        return view('client.topup.index', compact('balance', 'topups', 'consultationPayments'));
    }

    public function create()
    {
        return view('client.topup.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'payment_method' => 'required|string',
        ]);

        $topUp = TopUp::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        // Redirect ke halaman simulasi pembayaran
        return redirect()->route('client.topup.payment', $topUp);
    }

    public function payment(TopUp $topUp)
    {
        // Pastikan user yang akses adalah pemilik transaksi
        if ($topUp->user_id !== Auth::id() || $topUp->status !== 'pending') {
            return redirect()->route('client.topup.index');
        }

        return view('client.topup.payment', compact('topUp'));
    }

    public function process(Request $request, TopUp $topUp)
    {
        if ($topUp->user_id !== Auth::id() || $topUp->status !== 'pending') {
            abort(403);
        }

        // SIMULASI: Anggap pembayaran berhasil diterima dari Payment Gateway
        // Update status transaksi
        $topUp->update(['status' => 'success']);
        
        // Tambahkan saldo ke dompet client
        $topUp->user->clientProfile->increment('saldo_dompet', $topUp->amount);

        // Kirim notifikasi
        $topUp->user->notify(new TopUpSuccessNotification($topUp));

        return redirect()->route('client.topup.index')->with('success', 'Top Up berhasil! Saldo Anda telah bertambah.');
    }
}