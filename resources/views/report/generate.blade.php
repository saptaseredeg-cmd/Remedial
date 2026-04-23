<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-emerald-800 leading-tight">
            {{ __('Hasil Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Revenue</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="bg-gradient-to-br from-blue-400 to-blue-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Transaksi</p>
                    <p class="text-3xl font-bold">{{ $transactionCount }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 mb-6">
                <h3 class="text-xl font-bold text-slate-800 mb-4">Parameter Pencarian</h3>
                <p class="text-slate-600">
                    <span class="font-semibold">Dari:</span> {{ \Carbon\Carbon::parse($validated['start_date'])->format('d M Y') }} 
                    <span class="font-semibold ml-4">Sampai:</span> {{ \Carbon\Carbon::parse($validated['end_date'])->format('d M Y') }}
                </p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-slate-800">Daftar Transaksi</h3>
                    <a href="{{ route('report.index') }}" class="bg-slate-400 hover:bg-slate-500 text-white px-4 py-2 rounded-lg transition">
                        Kembali
                    </a>
                </div>

                @if ($transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Tipe</th>
                                    <th class="px-4 py-2 text-left">Customer</th>
                                    <th class="px-4 py-2 text-left">Layanan</th>
                                    <th class="px-4 py-2 text-left">Karyawan</th>
                                    <th class="px-4 py-2 text-left">Total</th>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $trans)
                                <tr class="border-b hover:bg-slate-50">
                                    <td class="px-4 py-2">#{{ $trans->id }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 text-xs font-bold rounded {{ $trans->customer_type === 'guest' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ ucfirst($trans->customer_type) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">{{ $trans->customer->name ?? '-' }}</td>
                                    <td class="px-4 py-2 font-semibold">{{ $trans->service->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $trans->karyawan->name ?? '-' }}</td>
                                    <td class="px-4 py-2 font-semibold">Rp {{ number_format($trans->total_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">{{ $trans->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-slate-500">
                        <p>Tidak ada transaksi pada periode ini</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
