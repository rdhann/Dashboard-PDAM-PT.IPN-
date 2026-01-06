@extends('layouts.user')

@section('content')
<div class="container">
    <h3 class="mb-4">Daftar Portal E-Proc PDAM</h3>

    {{-- Form tambah PDAM --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Tambah PDAM
        </div>
        <div class="card-body">
            <form action="{{ route('pdams.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama PDAM</label>
                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Contoh: PDAM Surya Sembada Surabaya" required>
                </div>
                <div class="mb-3">
                    <label for="portal" class="form-label">URL Portal E-Proc</label>
                    <input type="url" name="portal" id="portal" class="form-control" placeholder="https://lpse.surabaya.go.id/eproc4" required>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
            </form>
        </div>
    </div>

    {{-- Daftar PDAM --}}
    @if($pdams->isEmpty())
        <div class="alert alert-info">Belum ada data PDAM.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th width="50">#</th>
                    <th>Nama PDAM</th>
                    <th>Portal</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pdams as $pdam)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $pdam->nama }}</td>
                    <td><a href="{{ $pdam->portal }}" target="_blank">{{ $pdam->portal }}</a></td>
                    <td>
                        <form action="{{ route('pdams.destroy', $pdam->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
