@extends('layouts.user')

@section('content')
<div class="container-fluid mt-3">
    <div class="row">
        <!-- Sidebar PDAM -->
        <div class="col-md-3">
            <div class="list-group shadow-sm">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action active">
                    Daftar PDAM
                </a>
                @foreach(\App\Models\Pdam::all() as $item)
                    <a href="{{ route('pdams.show', $item->id) }}"
                       class="list-group-item list-group-item-action {{ $pdam->id == $item->id ? 'active' : '' }}">
                        {{ $item->nama }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    {{ $pdam->nama }}
                </div>
                <div class="card-body p-0" style="height: 80vh;">
                    @if($pdam->portal)
                        <iframe src="{{ $pdam->portal }}" width="100%" height="100%" frameborder="0"></iframe>
                    @else
                        <div class="text-center mt-5 text-muted">
                            <p>Portal e-Procurement tidak tersedia untuk PDAM ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
