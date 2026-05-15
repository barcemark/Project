<?php

namespace App\Http\Controllers;

use App\Models\TransactionNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = TransactionNotification::latest()->get();
        $pendingCount = TransactionNotification::where('status', 'pending')->count();
        $reviewCount = TransactionNotification::where('status', 'review')->count();
        $totalAmount = TransactionNotification::sum('amount');

        return view('transaction', compact('transactions', 'pendingCount', 'reviewCount', 'totalAmount'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'reference' => ['required', 'string', 'max:80', 'unique:transaction_notifications,reference'],
            'client_name' => ['required', 'string', 'max:255'],
            'bill_type' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:pending,paid,review'],
            'note' => ['nullable', 'string', 'max:3000'],
        ]);

        TransactionNotification::create($validated);

        return back()->with('transaction_success', 'Transaction bill notification was recorded.');
    }

    public function markRead(TransactionNotification $transactionNotification): RedirectResponse
    {
        $transactionNotification->update([
            'read_at' => now(),
        ]);

        return back()->with('transaction_success', 'Transaction bill notification marked as read.');
    }

    public function markAllRead(): RedirectResponse
    {
        TransactionNotification::whereNull('read_at')->update([
            'read_at' => now(),
        ]);

        return back()->with('transaction_success', 'All transaction bill notifications marked as read.');
    }
}
