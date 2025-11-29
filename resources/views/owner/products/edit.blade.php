@extends('layouts.app')

@section('title', 'Edit Product - SG Dokan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 fw-bold text-primary mb-1">Edit Product</h1>
            <p class="text-muted mb-0">{{ $product->name }}</p>
        </div>
        <div>
            <a href="{{ route('owner.products.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to Products
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <form method="POST" action="{{ route('owner.products.update', $product) }}" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-4">
                    <label class="form-label small">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control form-control-sm"
                        value="{{ old('name', $product->name) }}"
                        required
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Price</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="price"
                        class="form-control form-control-sm"
                        value="{{ old('price', $product->price) }}"
                        required
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label small">SKU</label>
                    <input
                        type="text"
                        name="sku"
                        class="form-control form-control-sm"
                        value="{{ old('sku', $product->sku) }}"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Category</label>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">No category</option>
                        @foreach ($shop->categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                {{-- Submit button --}}
                <div class="col-12 d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Save Changes
                    </button>
                </div>
            </form>

            @if ($errors->any())
                <div class="alert alert-danger mt-3 py-2">
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
    </div>
@endsection
