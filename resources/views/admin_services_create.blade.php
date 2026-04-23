<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-orange-800 leading-tight">{{ __('Buat Layanan') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <h3 class="text-2xl font-bold text-slate-800 mb-6">Formulir Layanan</h3>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Layanan</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 @error('name') border-red-500 @enderror" required>
                        @error('name')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-semibold text-slate-700 mb-2">Harga</label>
                        <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 @error('price') border-red-500 @enderror" required>
                        @error('price')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi</label>
                        <textarea id="description" name="description" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-3 justify-end pt-4">
                        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-slate-400 hover:bg-slate-500 text-white rounded-lg transition">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">Buat Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
