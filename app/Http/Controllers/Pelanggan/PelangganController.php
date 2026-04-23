<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    // Dashboard
    public function index() {
        $transactions = Transaction::where('customer_id', Auth::id())
                                  ->where('customer_type', 'registered')
                                  ->latest()
                                  ->get();
        $totalTransactions = $transactions->count();
        $totalSpent = $transactions->sum('total_price');
        return view('pelanggan.dashboard', compact('transactions', 'totalTransactions', 'totalSpent'));
    }

    // Transaction Management
    public function transactions() {
        $transactions = Transaction::where('customer_id', Auth::id())
                                  ->where('customer_type', 'registered')
                                  ->latest()
                                  ->get();
        return view('pelanggan.transactions.index', compact('transactions'));
    }

    public function createTransaction() {
        $services = Service::all();
        return view('pelanggan.transactions.create', compact('services'));
    }

    public function storeTransaction(Request $request) {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $service = Service::find($validated['service_id']);
        $totalPrice = $service->price * $validated['quantity'];

        // Ambil karyawan pertama (bisa disesuaikan dengan logic lainnya)
        $karyawan = \App\Models\User::where('role', 'karyawan')->first();

        if (!$karyawan) {
            return redirect()->back()->with('error', 'Tidak ada karyawan tersedia');
        }

        Transaction::create([
            'service_id' => $validated['service_id'],
            'customer_id' => Auth::id(),
            'karyawan_id' => $karyawan->id,
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'status' => 'pending',
            'customer_type' => 'registered'
        ]);

        return redirect()->route('pelanggan.transactions')->with('success', 'Transaksi berhasil dibuat');
    }

    public function cancelTransaction(Transaction $transaction) {
        if ($transaction->customer_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Tidak bisa membatalkan transaksi orang lain');
        }

        if ($transaction->status === 'completed') {
            return redirect()->back()->with('error', 'Tidak bisa membatalkan transaksi yang sudah selesai');
        }

        $transaction->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Transaksi berhasil dibatalkan');
    }
}
