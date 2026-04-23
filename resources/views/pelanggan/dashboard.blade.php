<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-sky-800 leading-tight italic">
            {{ __('Halo, ') }} {{ explode(' ', Auth::user()->name)[0] }}! 👋
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-gradient-to-br from-emerald-400 to-emerald-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Transaksi</p>
                    <p class="text-3xl font-bold">{{ $totalTransactions }}</p>
                </div>
                <div class="bg-gradient-to-br from-blue-400 to-blue-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Pengeluaran</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-gradient-to-r from-sky-400 to-blue-500 rounded-3xl p-8 mb-6 text-white relative overflow-hidden shadow-lg">
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold italic">Promo Member Baru!</h3>
                    <p class="mt-1 text-sky-100">Diskon 20% untuk cuci Bedcover. Gunakan kode: <span class="font-mono bg-white/20 px-2 rounded">FRESHNEW</span></p>
                </div>
                <div class="absolute -right-10 -bottom-10 text-white/10 text-9xl font-black italic">WASH</div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border border-sky-50">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        📦 Transaksi Saya
                    </h3>
                    <a href="{{ route('pelanggan.transactions.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition text-sm font-semibold">
                        + Buat Transaksi
                    </a>
                </div>

                @if ($transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">Layanan</th>
                                    <th class="px-4 py-2 text-left">Jumlah</th>
                                    <th class="px-4 py-2 text-left">Total Harga</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $trans)
                                <tr class="border-b hover:bg-slate-50">
                                    <td class="px-4 py-2 font-semibold">{{ $trans->service->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $trans->quantity }}</td>
                                    <td class="px-4 py-2 font-semibold">Rp {{ number_format($trans->total_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $trans->status === 'completed' ? 'bg-green-100 text-green-700' : ($trans->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                            {{ ucfirst($trans->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        @if ($trans->status === 'pending')
                                            <form action="{{ route('pelanggan.transactions.cancel', $trans) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('Batalkan transaksi ini?')">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="text-5xl mb-4 italic opacity-20">🛒</div>
                        <p class="text-slate-400 italic">Belum ada transaksi. <a href="{{ route('pelanggan.transactions.create') }}" class="text-emerald-600 font-semibold">Buat transaksi sekarang</a></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>