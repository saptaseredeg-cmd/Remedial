<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Dashboard laporan keuangan
    public function index() {
        $reports = Report::orderBy('date', 'desc')->paginate(15);
        
        // Hitung total revenue dari transaksi yang completed
        $totalRevenue = Transaction::where('status', 'completed')->sum('total_price');
        $totalTransactions = Transaction::where('status', 'completed')->count();
        $todayRevenue = Transaction::where('status', 'completed')
                                    ->whereDate('created_at', today())
                                    ->sum('total_price');
        
        return view('report.index', compact('reports', 'totalRevenue', 'totalTransactions', 'todayRevenue'));
    }

    // Generate laporan berdasarkan tanggal
    public function generate(Request $request) {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $transactions = Transaction::whereBetween('created_at', [
            $validated['start_date'] . ' 00:00:00',
            $validated['end_date'] . ' 23:59:59'
        ])->where('status', 'completed')->get();

        $totalRevenue = $transactions->sum('total_price');
        $transactionCount = $transactions->count();

        return view('report.generate', compact('transactions', 'totalRevenue', 'transactionCount', 'validated'));
    }

    // Excel export (opsional)
    public function export(Request $request) {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $transactions = Transaction::whereBetween('created_at', [
            $validated['start_date'] . ' 00:00:00',
            $validated['end_date'] . ' 23:59:59'
        ])->where('status', 'completed')->get();

        // Implement Excel export logic here if needed
        return response()->json(['success' => true]);
    }
}
