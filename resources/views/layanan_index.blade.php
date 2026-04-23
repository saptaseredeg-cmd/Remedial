<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-800 leading-tight">{{ __('Layanan') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-3xl p-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-bold">Daftar Layanan</h3>
                    <a href="{{ route('layanan.create') }}" class="inline-block bg-emerald-600 text-white px-4 py-2 rounded-lg">+ Tambah Layanan</a>
                </div>

                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">{{ session('success') }}</div>
                @endif

                @if($services->count())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-slate-600">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-4 py-2 text-left">ID</th>
                                    <th class="px-4 py-2 text-left">Nama</th>
                                    <th class="px-4 py-2 text-left">Harga</th>
                                    <th class="px-4 py-2 text-left">Deskripsi</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($services as $s)
                                <tr class="border-b hover:bg-slate-50">
                                    <td class="px-4 py-2">#{{ $s->id }}</td>
                                    <td class="px-4 py-2 font-semibold">{{ $s->name }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format($s->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">{{ $s->description }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('layanan.edit', $s) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                                        <form action="{{ route('layanan.destroy', $s) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-8 text-slate-500">Belum ada layanan.</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
