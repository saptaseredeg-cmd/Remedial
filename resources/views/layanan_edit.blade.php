<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight">{{ __('Edit Layanan') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <h3 class="text-2xl font-bold mb-6">Form Edit Layanan</h3>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('layanan.update', $service) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Layanan</label>
                        <input type="text" name="name" value="{{ old('name', $service->name) }}" class="w-full px-3 py-2 border rounded-lg" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $service->price) }}" class="w-full px-3 py-2 border rounded-lg" required min="0" step="0.01">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi (opsional)</label>
                        <textarea name="description" class="w-full px-3 py-2 border rounded-lg">{{ old('description', $service->description) }}</textarea>
                    </div>

                    <div class="flex gap-3 justify-end pt-4">
                        <a href="{{ route('layanan.index') }}" class="px-4 py-2 bg-slate-400 hover:bg-slate-500 text-white rounded-lg">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
