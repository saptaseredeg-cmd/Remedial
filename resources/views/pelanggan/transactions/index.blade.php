<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-sky-800 leading-tight">
            {{ __('Daftar Transaksi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-slate-800">Semua Transaksi Saya</h3>
                    <a href="{{ route('pelanggan.transactions.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition">
                        + Buat Transaksi
                    </a>
                </div>

                @if ($message = Session::get('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">
                        {{ $message }}
                    </div>
                @endif

                @if ($transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Layanan</th>
                                    <th class="px-4 py-2 text-left">Jumlah</th>
                                    <th class="px-4 py-2 text-left">Total Harga</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Tanggal</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $trans)
                                <tr class="border-b hover:bg-slate-50">
                                    <td class="px-4 py-2">#{{ $trans->id }}</td>
                                    <td class="px-4 py-2 font-semibold">{{ $trans->service->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $trans->quantity }}</td>
                                    <td class="px-4 py-2 font-semibold">Rp {{ number_format($trans->total_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $trans->status === 'completed' ? 'bg-green-100 text-green-700' : ($trans->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                            {{ ucfirst($trans->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">{{ $trans->created_at->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-2 text-center">
                                        @if ($trans->status === 'pending')
                                            <form action="{{ route('pelanggan.transactions.cancel', $trans) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm" onclick="return confirm('Batalkan transaksi ini?')">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-slate-400 text-sm">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-slate-500">
                        <p>Anda belum memiliki transaksi. <a href="{{ route('pelanggan.transactions.create') }}" class="text-emerald-600 font-semibold">Buat transaksi sekarang</a></p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
