<?php

namespace App\Http\Controllers\Professional;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\User;
use App\Notifications\NewWithdrawalRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->professionalProfile;
        
        // Riwayat Penarikan
        $withdrawals = $user->withdrawals()
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'withdrawals_page');

        // Riwayat Pendapatan (Janji Temu Selesai)
        $incomes = $user->appointmentsAsProfessional()
            ->where('status', 'completed')
            ->with('client')
            ->orderBy('updated_at', 'desc')
            ->paginate(5, ['*'], 'incomes_page');

        return view('professional.finance.index', compact('profile', 'withdrawals', 'incomes'));
    }

    public function create()
    {
        $user = Auth::user();
        $saldo = $user->professionalProfile->saldo_pendapatan;
        
        return view('professional.finance.create', compact('saldo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|numeric',
            'account_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:50000', // Minimal penarikan misal 50rb
        ]);

        $user = Auth::user();
        $profile = $user->professionalProfile;

        if ($request->amount > $profile->saldo_pendapatan) {
            return back()->withErrors(['amount' => 'Saldo pendapatan tidak mencukupi.']);
        }

        // Kurangi saldo saat request dibuat (lock funds)
        $profile->decrement('saldo_pendapatan', $request->amount);

        $withdrawal = Withdrawal::create([
            'professional_id' => $user->id,
            'amount' => $request->amount,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        // Kirim notifikasi ke semua Admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new NewWithdrawalRequestNotification($withdrawal));
        }

        return redirect()->route('professional.finance.index')->with('success', 'Permintaan penarikan dana berhasil dikirim.');
    }
}