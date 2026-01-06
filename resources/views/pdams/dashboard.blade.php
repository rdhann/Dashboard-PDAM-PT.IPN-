@extends('layouts.user')

@section('title', 'Dashboard PDAM')

@section('user-content')
<h3>Dashboard PDAM</h3>
<p>Selamat datang di sistem E-Proc Dashboard PDAM.</p>

<div class="row">
    <div class="col-md-4">
        <div class="card text-center shadow-sm p-3">
            <h5>Total PDAM</h5>
            <p class="fw-bold fs-4">{{ $totalPdam ?? 0 }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm p-3">
            <h5>Total Pengguna</h5>
            <p class="fw-bold fs-4">{{ $totalUser ?? 0 }}</p>
        </div>
    </div>
</div>
@endsection
