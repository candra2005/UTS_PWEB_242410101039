@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark">User Profile</h4>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
            <div class="mx-auto mb-3" style="width:100px; height:100px; overflow:hidden; border-radius: 50%;">
                <img src="{{ asset('images/avatar.png') }}" alt="Avatar" class="img-fluid bg-secondary w-100 h-100 object-fit-cover">
            </div>
            <h5 class="fw-bold mb-1">{{ $username }}</h5>
            <p class="text-muted small mb-3">Network Administrator</p>
            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Active Account</span>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Informasi Akun</h5>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-semibold">Username</div>
                    <div class="col-sm-8 fw-semibold text-dark">{{ $username }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-semibold">Role</div>
                    <div class="col-sm-8 text-dark">Network Administrator</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-semibold">Departemen</div>
                    <div class="col-sm-8 text-dark">Divisi IT & Infrastruktur</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted fw-semibold">Email</div>
                    <div class="col-sm-8 text-primary">{{ strtolower($username) }}@netmanage.local</div>
                </div>
                <div class="row">
                    <div class="col-sm-4 text-muted fw-semibold">Hak Akses</div>
                    <div class="col-sm-8">
                        <span class="badge bg-dark bg-opacity-10 text-dark me-1">Pengelolaan Perangkat</span>
                        <span class="badge bg-dark bg-opacity-10 text-dark">Sistem Monitoring</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
