<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-orange-800 leading-tight">
            {{ __('Buat Transaksi Guest') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Formulir Transaksi Guest</h3>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('karyawan.guest-transactions.store') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label for="service_id" class="block text-sm font-semibold text-slate-700 mb-2">Pilih Layanan</label>
                        <select class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 @error('service_id') border-red-500 @enderror" id="service_id" name="service_id" required>
                            <option value="">Pilih Layanan</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                    {{ $service->name }} - Rp {{ number_format($service->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_id')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-semibold text-slate-700 mb-2">Jumlah (kg)</label>
                        <input type="number" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 @error('quantity') border-red-500 @enderror" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                        @error('quantity')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="guest_name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Tamu</label>
                        <input type="text" id="guest_name" name="guest_name" value="{{ old('guest_name') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 @error('guest_name') border-red-500 @enderror" required>
                        @error('guest_name')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="guest_email" class="block text-sm font-semibold text-slate-700 mb-2">Email Tamu</label>
                        <input type="email" id="guest_email" name="guest_email" value="{{ old('guest_email') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 @error('guest_email') border-red-500 @enderror" required>
                        @error('guest_email')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-3 justify-end pt-4">
                        <a href="{{ route('karyawan.guest-transactions') }}" class="px-4 py-2 bg-slate-400 hover:bg-slate-500 text-white rounded-lg transition">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">Buat Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
