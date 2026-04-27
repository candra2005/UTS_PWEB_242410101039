@extends('layouts.app')

@section('title', 'All Devices')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark">All Devices</h4>
</div>

<div class="row g-4">
    <div class="col-xl-9">
        <div class="row g-3">
            @foreach($perangkat as $item)
            <div class="col-sm-6 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3 d-flex justify-content-center align-items-center bg-light rounded-4" style="height: 160px; overflow: hidden;">
                            <img src="{{ asset('images/' . $item['image']) }}" alt="{{ $item['nama'] }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        </div>

                        <h6 class="fw-bold text-dark text-start mb-1">{{ $item['nama'] }}</h6>
                        <p class="text-muted small text-start mb-2" style="line-height: 1.3;">
                            {{ $item['jenis'] }} &bull; {{ $item['lokasi'] }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="text-success fw-bold">{{ $item['ip'] }}</span>
                            <span class="badge {{ $item['status'] == 'Aktif' ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $item['status'] == 'Aktif' ? 'text-success' : 'text-danger' }}">
                                {{ $item['status'] }}
                            </span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 p-3 pt-0 text-center">
                        <button class="btn btn-outline-secondary btn-sm w-100 rounded-3 fw-semibold">
                            <i class="bi bi-gear me-1"></i> Manage Device
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">Network Summary</h6>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Total Devices</span>
                    <span class="fw-semibold">{{ count($perangkat) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Online</span>
                    <span class="fw-semibold text-success">
                        {{ collect($perangkat)->where('status', 'Aktif')->count() }}
                    </span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Offline</span>
                    <span class="fw-semibold text-danger">
                        {{ collect($perangkat)->where('status', 'Nonaktif')->count() }}
                    </span>
                </div>

                <hr class="my-4 border-secondary border-opacity-25">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-muted fw-semibold">System Health</span>
                    <span class="fs-5 fw-bold text-success">98%</span>
                </div>

                <button class="btn btn-success w-100 rounded-3 py-2 fw-semibold">
                    Generate Report
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
