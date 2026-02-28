<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Package;
use App\Models\Commission;
use App\Models\Withdrawal;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_commissions' => Commission::sum('amount'),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'total_withdrawal_amount' => Withdrawal::where('status', 'pending')->sum('amount'),
            'total_packages' => Package::count(),
        ];

        $recent_users = User::latest()
            ->limit(10)
            ->get();

        $pending_withdrawals = Withdrawal::with('user')
            ->where('status', 'pending')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'pending_withdrawals'));
    }
}
