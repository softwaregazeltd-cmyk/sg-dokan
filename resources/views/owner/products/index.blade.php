@extends('layouts.app')

@section('title', 'Products - SG Dokan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 fw-bold text-primary mb-1">{{ $shop->name }} - Products</h1>
            <p class="text-muted mb-0">Manage your products</p>
        </div>
        <div>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to Dashboard
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success py-2">
            {{ session('success') }}
        </div>
    @endif

    {{-- New product form --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <h6 class="card-title mb-3">Add New Product</h6>
            <form method="POST" action="{{ route('owner.products.store') }}" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label small">Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Price</label>
                    <input type="number" step="0.01" min="0" name="price" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">SKU</label>
                    <input type="text" name="sku" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Category</label>
                    <select name="category_id" class="form-select form-select-sm">
                        <option value="">No category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Save Product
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

    {{-- Products table --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="card-title mb-0">Product List</h6>
                <form method="GET" action="{{ route('owner.products.index') }}" class="d-flex" role="search">
                    <input
                        type="text"
                        name="q"
                        class="form-control form-control-sm me-2"
                        placeholder="Search name / SKU / barcode"
                        value="{{ $q ?? '' }}"
                    >
                    <button class="btn btn-outline-secondary btn-sm" type="submit">Search</button>
                </form>
            </div>


            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>SKU</th>
                        <th>Category</th>
                        <th class="text-end">Price</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>

                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->category ? $product->category->name : '-' }}</td>
                            <td class="text-end">{{ number_format($product->price, 2) }}</td>

                            <td class="text-end">{{ number_format($product->price, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('owner.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">
                                    Edit
                                </a>
                                <form
                                    action="{{ route('owner.products.destroy', $product) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Delete this product?');"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                No products yet. Use the form above to add one.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
