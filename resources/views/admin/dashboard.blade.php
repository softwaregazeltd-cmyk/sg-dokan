@extends('layouts.app')

@section('title', 'Admin Dashboard - SG Dokan')

@section('content')
    <div class="text-white mb-4">
        <h1 class="h4 fw-bold">Admin Dashboard</h1>
        <p class="text-secondary mb-0">Welcome, {{ $user->name }} (Super Admin)</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total Shops</p>
                    <h2 class="h3 fw-bold mb-0">{{ $shopsCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total Products</p>
                    <h2 class="h3 fw-bold mb-0">{{ $productsCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <p class="text-muted small mb-1">Total Orders</p>
                    <h2 class="h3 fw-bold mb-0">{{ $ordersCount }}</h2>
                </div>
            </div>
        </div>
    </div>
@endsection
