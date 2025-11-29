@extends('layouts.app')

@section('title', 'Edit Category - SG Dokan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 fw-bold text-primary mb-1">Edit Category</h1>
            <p class="text-muted mb-0">{{ $category->name }}</p>
        </div>
        <div>
            <a href="{{ route('owner.categories.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to Categories
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <form method="POST" action="{{ route('owner.categories.update', $category) }}" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label class="form-label small">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control form-control-sm"
                        value="{{ old('name', $category->name) }}"
                        required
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
