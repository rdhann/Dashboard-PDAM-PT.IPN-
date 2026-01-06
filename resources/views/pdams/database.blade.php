@extends('layouts.admin')

@section('title', 'Database PDAM')

@section('admin-content')
<h3>Database PDAM</h3>
<a href="#" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">+ Tambah PDAM</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama PDAM</th>
            <th>Jumlah Pelanggan</th>
            <th>Portal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pdams as $pdam)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pdam->nama }}</td>
                <td>{{ number_format($pdam->pelanggan) }}</td>
                <td>
                    @if($pdam->portal)
                        <a href="{{ $pdam->portal }}" target="_blank">{{ $pdam->portal }}</a>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('pdams.destroy', $pdam->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada data PDAM.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
