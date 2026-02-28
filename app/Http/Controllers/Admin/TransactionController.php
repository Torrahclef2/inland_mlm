<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display transaction log listing
     */
    public function index(Request $request)
    {
        $query = Transaction::with('user')->latest('created_at');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            })->orWhere('reference', 'like', "%{$search}%");
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->paginate(25);

        // Calculate statistics
        $total = Transaction::count();
        $totalCredits = Transaction::where('type', 'credit')->sum('amount');
        $totalDebits = Transaction::where('type', 'debit')->sum('amount');
        $pending = Transaction::where('status', 'pending')->count();

        return view('admin.transactions.index', compact(
            'transactions',
            'total',
            'totalCredits',
            'totalDebits',
            'pending'
        ));
    }

    /**
     * Display transaction details
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('user');
        return view('admin.transactions.show', compact('transaction'));
    }
}
