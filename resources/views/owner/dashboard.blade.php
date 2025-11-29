@extends('layouts.app')

@section('title', 'Shop Dashboard - SG Dokan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold text-primary mb-1">
                {{ $shop ? $shop->name : 'No Shop Connected' }}
            </h1>
            <p class="text-muted mb-0">
                Welcome, {{ $user->name }} (Shop Owner)
            </p>
        </div>

        @if ($shop)
            <div class="btn-group">
                <a href="{{ route('owner.products.index') }}" class="btn btn-outline-primary btn-sm">
                    Products
                </a>
                <a href="{{ route('owner.pos') }}" class="btn btn-primary btn-sm">
                    POS
                </a>
                <a href="{{ route('owner.settings.shop') }}" class="btn btn-outline-secondary btn-sm">
                    Settings
                </a>
            </div>
        @endif


    </div>

   


    @if (! $shop)
        <div class="alert alert-warning">
            No shop is linked to this account yet.
        </div>
    @else
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <p class="text-muted small mb-1">Products</p>
                        <h2 class="h3 fw-bold mb-0">{{ $productsCount }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <p class="text-muted small mb-1">Orders</p>
                        <h2 class="h3 fw-bold mb-0">{{ $ordersCount }}</h2>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
