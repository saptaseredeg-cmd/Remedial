<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-blue-800 leading-tight">
            {{ __('Owner Executive Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-blue-600 rounded-3xl p-6 shadow-lg shadow-blue-200 text-white">
                    <p class="text-blue-100 text-sm font-semibold uppercase">Total Omzet Bulan Ini</p>
                    <h3 class="text-3xl font-bold mt-2">Rp 12.500.000</h3>
                </div>
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                    <p class="text-slate-400 text-sm font-semibold uppercase">Total Transaksi</p>
                    <h3 class="text-3xl font-bold mt-2 text-slate-800">450 <span class="text-sm font-normal text-slate-400">Order</span></h3>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border border-slate-100">
                <h3 class="font-bold text-lg text-slate-800 mb-4 text-center">📈 Grafik Pertumbuhan Bisnis</h3>
                <div class="h-48 bg-slate-50 rounded-2xl flex items-center justify-center border-2 border-dashed border-slate-200">
                    <span class="text-slate-400 italic">Area Grafik Laporan Keuangan (Placeholder)</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>