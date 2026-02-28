<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display transaction history
     */
    public function index(Request $request)
    {
        $user = auth('web')->user();
        
        $query = Transaction::where('user_id', $user->id);

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->latest()->paginate(20);

        // Statistics
        $stats = [
            'total_deposits' => Transaction::where('user_id', $user->id)
                ->where('type', 'deposit')
                ->where('status', 'completed')
                ->sum('amount'),
            'total_withdrawals' => Transaction::where('user_id', $user->id)
                ->where('type', 'withdrawal')
                ->where('status', 'completed')
                ->sum('amount'),
            'total_commissions' => Transaction::where('user_id', $user->id)
                ->where('type', 'commission')
                ->where('status', 'completed')
                ->sum('amount'),
            'total_packages' => Transaction::where('user_id', $user->id)
                ->where('type', 'package_purchase')
                ->where('status', 'completed')
                ->sum('amount'),
        ];

        return view('user.transactions.index', compact('transactions', 'stats', 'user'));
    }
}
