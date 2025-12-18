<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function adminIndex()
    {
        $transactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function adminCreate()
    {
        $users = User::all();
        return view('admin.transactions.create', compact('users'));
    }

    public function adminStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'barcode' => 'required|string|unique:transactions',
            'status' => 'required|in:pending,completed,failed',
            'payment_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        Transaction::create($request->all());

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function adminShow(Transaction $transaction)
    {
        return view('admin.transactions.show', compact('transaction'));
    }

    public function adminEdit(Transaction $transaction)
    {
        $users = User::all();
        return view('admin.transactions.edit', compact('transaction', 'users'));
    }

    public function adminUpdate(Request $request, Transaction $transaction)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'barcode' => 'required|string|unique:transactions,barcode,' . $transaction->id,
            'status' => 'required|in:pending,completed,failed',
            'payment_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $transaction->update($request->all());

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function adminDestroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('admin.transactions.index')->with('success', 'Transaction deleted successfully.');
    }

    public function printBarcode(Transaction $transaction)
    {
        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($transaction->barcode, $generator::TYPE_CODE_128);

        return view('admin.transactions.barcode', compact('transaction', 'barcode'));
    }


    public function userIndex()
    {
        // Get only completed transactions (salary payments)
        $transactions = auth()->user()->transactions()
            ->where('status', 'completed')
            ->latest()
            ->paginate(10);

        // Calculate summary statistics
        $totalSalary = auth()->user()->transactions()
            ->where('status', 'completed')
            ->sum('amount');

        $paymentCount = auth()->user()->transactions()
            ->where('status', 'completed')
            ->count();

        $averageSalary = $paymentCount > 0 ? $totalSalary / $paymentCount : 0;

        return view('transactions.index', compact(
            'transactions',
            'totalSalary',
            'paymentCount',
            'averageSalary'
        ));
    }

    public function userShow(Transaction $transaction)
    {
        // Ensure user can only view their own transactions
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('transactions.show', compact('transaction'));
    }
}
