@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark">Dashboard Overview</h4>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted fw-semibold">Total Devices</div>
                    <div class="bg-primary bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-hdd-network-fill text-primary"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0">6</h3>
                <div class="text-success small mt-2"><i class="bi bi-arrow-up-short"></i>1 added this week</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted fw-semibold">Active Devices</div>
                    <div class="bg-success bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0">5</h3>
                <div class="text-muted small mt-2">All running smoothly</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted fw-semibold">Offline Devices</div>
                    <div class="bg-danger bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-x-circle-fill text-danger"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0">1</h3>
                <div class="text-danger small mt-2"><i class="bi bi-exclamation-triangle"></i> Needs attention</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted fw-semibold">Network Load</div>
                    <div class="bg-warning bg-opacity-10 rounded-3 p-2">
                        <i class="bi bi-activity text-warning"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-0">42%</h3>
                <div class="text-muted small mt-2">Average usage</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">System Information</h5>
        <p class="text-muted mb-0">
            Welcome to NetManage. This system helps you monitor all networking equipment.
            Use the "All Devices" tab on the left to manage the configuration.
        </p>
    </div>
</div>
@endsection
