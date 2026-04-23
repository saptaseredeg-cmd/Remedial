<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 dark:text-gray-200 leading-tight">
            {{ __('Welcome Back') }}, {{ Auth::user()->name }}!
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @php
                $roleColor = match(auth()->user()->role) {
                    'owner' => 'blue',
                    'admin' => 'emerald',
                    'karyawan' => 'orange',
                    default => 'sky',
                };
            @endphp
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-3xl border border-{{ $roleColor }}-100 p-8">
                <div class="flex items-center gap-6">
                    <div class="p-4 bg-{{ $roleColor }}-100 rounded-2xl">
                        <svg class="w-10 h-10 text-{{ $roleColor }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white uppercase tracking-tight">Dashboard {{ Auth::user()->role }}</h3>
                        <p class="text-slate-500 dark:text-gray-400">Anda berhasil login ke sistem manajemen FreshWash.</p>
                    </div>
                </div>
                
                <div class="mt-8 pt-8 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Status Akun</p>
                        <p class="text-lg font-semibold text-{{ $roleColor }}-600 italic">Aktif (Verified)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>