<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-orange-800 leading-tight italic">
            {{ __('Halo, ') }} {{ explode(' ', Auth::user()->name)[0] }}! 👋
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-gradient-to-br from-orange-400 to-orange-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Transaksi</p>
                    <p class="text-3xl font-bold">{{ $totalTransactions }}</p>
                </div>
                <div class="bg-gradient-to-br from-amber-400 to-amber-600 text-white p-6 rounded-2xl shadow">
                    <p class="text-sm opacity-90">Total Revenue</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-slate-800">Transaksi Pelanggan Terdaftar</h3>
                        <a href="{{ route('karyawan.customer-transactions.create') }}" class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm">
                            + Buat
                        </a>
                    </div>
                    <p class="text-2xl font-bold text-emerald-600">Kelola transaksi untuk pelanggan terdaftar</p>
                    <a href="{{ route('karyawan.customer-transactions') }}" class="inline-block mt-4 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition">
                        Lihat Detail
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-slate-800">Transaksi Guest</h3>
                        <a href="{{ route('karyawan.guest-transactions.create') }}" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                            + Buat
                        </a>
                    </div>
                    <p class="text-2xl font-bold text-blue-600">Kelola transaksi untuk tamu/guest</p>
                    <a href="{{ route('karyawan.guest-transactions') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                        Lihat Detail
                    </a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 mb-6">
                <h3 class="text-xl font-bold mb-4">Layanan</h3>
                <p class="text-sm text-slate-500">Kelola daftar layanan (layanan = service)</p>
                <a href="{{ route('layanan.index') }}" class="inline-block mt-4 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg transition">Kelola Layanan</a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Transaksi Terbaru</h3>

                @if ($transactions->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Tipe</th>
                                    <th class="px-4 py-2 text-left">Layanan</th>
                                    <th class="px-4 py-2 text-left">Total</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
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
                                    <td class="px-4 py-2 font-semibold">{{ $trans->service->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format($trans->total_price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-3 py-1 text-xs font-bold rounded-full {{ $trans->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                            {{ ucfirst($trans->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        @if ($trans->status === 'pending')
                                            <form action="{{ route('karyawan.transactions.complete', $trans) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-green-600 hover:text-green-800 font-semibold text-sm">
                                                    Selesai
                                                </button>
                                            </form>
                                        @elseif ($trans->status === 'cancelled')
                                            <form action="{{ route('karyawan.transactions.destroy', $trans) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-slate-500">
                        <p>Belum ada transaksi</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>