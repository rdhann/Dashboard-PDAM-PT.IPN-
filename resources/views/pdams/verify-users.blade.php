@extends('layouts.admin')

@section('title', 'Verifikasi Pengguna')

@section('admin-content')
<h3>Verifikasi Pengguna</h3>

<table class="table table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                @if($user->verified)
                    <span class="badge bg-success">Terverifikasi</span>
                @else
                    <span class="badge bg-warning text-dark">Belum</span>
                @endif
            </td>
            <td>
                @if(!$user->verified)
                    <form action="{{ route('verify.user', $user->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success btn-sm">Verifikasi</button>
                    </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">Tidak ada data pengguna.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
