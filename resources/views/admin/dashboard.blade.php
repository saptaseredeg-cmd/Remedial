<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-emerald-800 leading-tight">
            {{ __('Admin Control Panel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8 border-l-8 border-emerald-500">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-800 uppercase italic">Master Data Management</h3>
                        <p class="text-slate-500 mt-1 text-sm">Kelola daftar harga, layanan laundry, dan hak akses user.</p>
                    </div>
                    <span class="bg-emerald-100 text-emerald-600 text-xs font-bold px-3 py-1 rounded-full">SYSTEM ADMIN</span>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                    <a href="{{ route('admin.users') }}" class="p-4 bg-emerald-50 hover:bg-emerald-100 rounded-2xl transition text-center border border-emerald-100">
                        <span class="block text-xl">👥</span>
                        <span class="text-xs font-bold text-emerald-700">Data User</span>
                    </a>

                    <a href="{{ route('layanan.index') }}" class="p-4 bg-emerald-50 hover:bg-emerald-100 rounded-2xl transition text-center border border-emerald-100">
                        <span class="block text-xl">🧺</span>
                        <span class="text-xs font-bold text-emerald-700">Layanan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>