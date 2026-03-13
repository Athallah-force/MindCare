<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Withdrawal;
use App\Notifications\WithdrawalStatusNotification;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        // Ambil daftar withdrawal, urutkan pending di atas
        $withdrawals = Withdrawal::with(['professional'])
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'paid', 'rejected')")
            ->latest()
            ->paginate(10);

        $commission = Setting::where('key', 'commission_percentage')->value('value') ?? 0;

        // Hitung total untuk statistik
        $totalApprovedWithdrawals = Withdrawal::whereIn('status', ['approved', 'paid'])->sum('amount');
        $totalPendingWithdrawals = Withdrawal::where('status', 'pending')->sum('amount');
        $totalRejectedWithdrawals = Withdrawal::where('status', 'rejected')->sum('amount');

        return view('admin.finance.index', compact('withdrawals', 'commission', 'totalApprovedWithdrawals', 'totalPendingWithdrawals', 'totalRejectedWithdrawals'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'commission' => 'required|numeric|min:0|max:100',
        ]);

        Setting::updateOrCreate(
            ['key' => 'commission_percentage'],
            ['value' => $request->commission]
        );

        return back()->with('success', 'Persentase komisi berhasil diperbarui.');
    }

    public function approve(Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return back()->withErrors('Hanya permintaan pending yang dapat disetujui.');
        }

        $withdrawal->update(['status' => 'paid']);

        // Kirim notifikasi ke profesional
        $withdrawal->professional->notify(new WithdrawalStatusNotification($withdrawal));

        return back()->with('success', 'Permintaan penarikan disetujui dan dana ditandai sebagai cair.');
    }

    public function reject(Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return back()->withErrors('Hanya permintaan pending yang dapat ditolak.');
        }

        // Kembalikan saldo ke profesional karena request ditolak
        $withdrawal->professional->professionalProfile->increment('saldo_pendapatan', $withdrawal->amount);
        
        $withdrawal->update(['status' => 'rejected']);

        // Kirim notifikasi ke profesional
        $withdrawal->professional->notify(new WithdrawalStatusNotification($withdrawal));

        return back()->with('success', 'Permintaan penarikan ditolak dan dana dikembalikan ke profesional.');
    }
}