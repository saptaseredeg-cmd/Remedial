<?php

namespace App\Http\Controllers\Karyawan;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KaryawanController extends Controller {
    // Dashboard
    public function index() {
        $transactions = Transaction::where('karyawan_id', Auth::id())->latest()->get();
        $totalTransactions = $transactions->count();
        $totalRevenue = $transactions->sum('total_price');
        return view('karyawan.dashboard', compact('transactions', 'totalTransactions', 'totalRevenue'));
    }

    // Transaction Management untuk pelanggan terdaftar
    public function customerTransactions() {
        $transactions = Transaction::where('karyawan_id', Auth::id())
                                  ->where('customer_type', 'registered')
                                  ->latest()
                                  ->get();
        return view('karyawan.transactions.customer-index', compact('transactions'));
    }

    public function createCustomerTransaction() {
        $services = Service::all();
        $customers = User::where('role', 'pelanggan')->get();
        return view('karyawan.transactions.customer-create', compact('services', 'customers'));
    }

    public function storeCustomerTransaction(Request $request) {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_id' => 'required|exists:users,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // Verifikasi customer adalah pelanggan
        $customer = User::find($validated['customer_id']);
        if ($customer->role !== 'pelanggan') {
            return redirect()->back()->with('error', 'Customer harus berperan sebagai pelanggan');
        }

        $service = Service::find($validated['service_id']);
        $totalPrice = $service->price * $validated['quantity'];

        Transaction::create([
            'service_id' => $validated['service_id'],
            'customer_id' => $validated['customer_id'],
            'karyawan_id' => Auth::id(),
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'status' => 'pending',
            'customer_type' => 'registered'
        ]);

        return redirect()->route('karyawan.customer-transactions')->with('success', 'Transaksi pelanggan berhasil dibuat');
    }

    // Transaction Management untuk guest
    public function guestTransactions() {
        $transactions = Transaction::where('karyawan_id', Auth::id())
                                  ->where('customer_type', 'guest')
                                  ->latest()
                                  ->get();
        return view('karyawan.transactions.guest-index', compact('transactions'));
    }

    public function createGuestTransaction() {
        $services = Service::all();
        return view('karyawan.transactions.guest-create', compact('services'));
    }

    public function storeGuestTransaction(Request $request) {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'quantity' => 'required|integer|min:1',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255'
        ]);

        $service = Service::find($validated['service_id']);
        $totalPrice = $service->price * $validated['quantity'];

        Transaction::create([
            'service_id' => $validated['service_id'],
            'customer_id' => null,
            'karyawan_id' => Auth::id(),
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
            'status' => 'pending',
            'customer_type' => 'guest',
            'guest_name' => $validated['guest_name'],
            'guest_email' => $validated['guest_email']
        ]);

        return redirect()->route('karyawan.guest-transactions')->with('success', 'Transaksi guest berhasil dibuat');
    }

    // Complete transaction
    public function completeTransaction(Transaction $transaction) {
        if ($transaction->karyawan_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Tidak bisa menyelesaikan transaksi orang lain');
        }

        $transaction->update(['status' => 'completed']);
        return redirect()->back()->with('success', 'Transaksi berhasil diselesaikan');
    }

    // Delete transaction when cancelled
    public function destroyTransaction(Transaction $transaction) {
        if ($transaction->karyawan_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus transaksi orang lain');
        }

        if ($transaction->status !== 'cancelled') {
            return redirect()->back()->with('error', 'Hanya transaksi yang dibatalkan yang bisa dihapus');
        }

        $transaction->delete();
        return redirect()->back()->with('success', 'Transaksi berhasil dihapus');
    }
}
