@extends('layouts.app')

@section('title', 'Shop Settings - SG Dokan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 fw-bold text-primary mb-1">Shop Settings</h1>
            <p class="text-muted mb-0">Update your shop information</p>
        </div>
        <div>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to Dashboard
            </a>
        </div>
    </div>

    {{-- Settings nav --}}
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('owner.settings.shop') }}">Shop</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('owner.categories.index') }}">Categories</a>
        </li>
    </ul>

    @if (session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <form method="POST" action="{{ route('owner.settings.shop.update') }}" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label class="form-label small">Shop Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control form-control-sm"
                        value="{{ old('name', $shop->name) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label small">Shop Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control form-control-sm"
                        value="{{ old('email', $shop->email) }}"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label small">Phone</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control form-control-sm"
                        value="{{ old('phone', $shop->phone) }}"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label small">Address</label>
                    <input
                        type="text"
                        name="address"
                        class="form-control form-control-sm"
                        value="{{ old('address', $shop->address) }}"
                    >
                </div>

                <div class="col-12 d-flex justify-content-end mt-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
