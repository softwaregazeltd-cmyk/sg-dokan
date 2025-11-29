@extends('layouts.app')

@section('title', 'Categories - SG Dokan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h5 fw-bold text-primary mb-1">Product Categories</h1>
            <p class="text-muted mb-0">Manage categories for {{ $shop->name }}</p>
        </div>
        <div>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Back to Dashboard
            </a>
        </div>
    </div>

    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('owner.settings.shop') }}">Shop</a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('owner.categories.index') }}">Categories</a>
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

    {{-- Add category --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <h6 class="card-title mb-3">Add New Category</h6>
            <form method="POST" action="{{ route('owner.categories.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label small">Name</label>
                    <input type="text" name="name" class="form-control form-control-sm" required>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Categories list --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="card-title mb-0">Category List</h6>
                <input
                    type="text"
                    id="category-search"
                    class="form-control form-control-sm"
                    style="max-width: 260px;"
                    placeholder="Search categories..."
                >
            </div>


            <div class="table-responsive">
                <table class="table table-sm align-middle" id="categories-table">
                    <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td class="text-end">
                                <a href="{{ route('owner.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">
                                    Edit
                                </a>
                                <form
                                    action="{{ route('owner.categories.destroy', $category) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Delete this category?');"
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
                            <td colspan="2" class="text-center text-muted py-3">
                                No categories yet. Use the form above to add one.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            (function () {
                const searchInput = document.getElementById('category-search');
                const table = document.querySelector('#categories-table');

                if (!searchInput || !table) return;

                const rows = table.querySelectorAll('tbody tr');

                searchInput.addEventListener('input', function () {
                    const term = this.value.toLowerCase();

                    rows.forEach(row => {
                        const nameCell = row.querySelector('td');
                        const name = (nameCell?.textContent || '').toLowerCase();
                        row.style.display = name.includes(term) ? '' : 'none';
                    });
                });
            })();
        </script>
        @endpush

@endsection
