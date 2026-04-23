<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-emerald-800 leading-tight">
            {{ __('Laporan Keuangan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Revenue</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="bg-gradient-to-br from-blue-400 to-blue-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Transaksi</p>
                    <p class="text-3xl font-bold">{{ $totalTransactions }}</p>
                </div>
                <div class="bg-gradient-to-br from-orange-400 to-orange-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Revenue Hari Ini</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 mb-6">
                <h3 class="text-xl font-bold text-slate-800 mb-4">Generate Laporan Custom</h3>
                <form action="{{ route('report.generate') }}" method="POST" class="flex gap-4 items-end">
                    @csrf
                    <div>
                        <label for="start_date" class="block text-sm font-semibold text-slate-700 mb-2">Dari Tanggal</label>
                        <input type="date" class="px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600" id="start_date" name="start_date" required>
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-semibold text-slate-700 mb-2">Sampai Tanggal</label>
                        <input type="date" class="px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600" id="end_date" name="end_date" required>
                    </div>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2 rounded-lg transition">
                        Generate
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Laporan Terakhir</h3>

                @if ($reports->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-left">Total Revenue</th>
                                    <th class="px-4 py-2 text-left">Jumlah Transaksi</th>
                                    <th class="px-4 py-2 text-left">Dibuat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reports as $report)
                                <tr class="border-b hover:bg-slate-50">
                                    <td class="px-4 py-2 font-semibold">{{ $report->date->format('d M Y') }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format($report->total_revenue, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">{{ $report->transaction_count }} transaksi</td>
                                    <td class="px-4 py-2 text-slate-400">{{ $report->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $reports->links() }}
                    </div>
                @else
                    <div class="text-center py-8 text-slate-500">
                        <p>Belum ada laporan. <a href="#" class="text-emerald-600 font-semibold">Generate laporan</a></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
