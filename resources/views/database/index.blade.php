@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4">Database PDAM</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pdams.store') }}" method="POST" class="mb-6">
        @csrf
        <div class="flex space-x-4">
            <input type="text" name="nama_pdam" placeholder="Nama PDAM" class="border p-2 rounded w-1/3" required>
            <input type="url" name="url_portal" placeholder="URL Portal E-Proc" class="border p-2 rounded w-1/2" required>
            <button type="submit" class="bg-blue-600 text-white px-4 rounded hover:bg-blue-700">Tambah</button>
        </div>
    </form>

    <table class="w-full border-collapse">
        <thead>
            <tr class="bg-blue-100">
                <th class="border p-2">No</th>
                <th class="border p-2">Nama PDAM</th>
                <th class="border p-2">URL Portal</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pdams as $index => $pdam)
                <tr>
                    <td class="border p-2 text-center">{{ $index + 1 }}</td>
                    <td class="border p-2">{{ $pdam->nama_pdam }}</td>
                    <td class="border p-2"><a href="{{ $pdam->url_portal }}" target="_blank" class="text-blue-600 underline">{{ $pdam->url_portal }}</a></td>
                    <td class="border p-2 text-center">
                        <form action="{{ route('pdams.destroy', $pdam->id) }}" method="POST" onsubmit="return confirm('Yakin hapus PDAM ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="border p-4 text-center text-gray-500">Belum ada data PDAM.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
