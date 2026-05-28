@extends('layouts.app')

@section('title', 'Institutes')

@section('content')

    <div class="container-fluid py-3">

        <div class="card shadow border-0 rounded-3">

            <!-- Card Header -->
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">

                <h4 class="mb-0 fw-bold text-dark">
                    Institutes
                </h4>

                <a href="{{ route('institutes.create') }}" class="btn btn-success ms-auto">
                    <i class="bi bi-plus-circle"></i> Add Institute
                </a>

            </div>

            <!-- Card Body -->
            <div class="card-body">

                <!-- Search Form -->
                <form method="GET" action="{{ route('institutes.index') }}" class="row g-3 mb-4">

                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search by Name or Location"
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3 d-flex gap-2">

                        <button type="submit" class="btn btn-primary">
                            Search
                        </button>

                        <a href="{{ route('institutes.index') }}" class="btn btn-secondary">
                            Reset
                        </a>

                    </div>

                </form>

                <!-- Responsive Table -->
                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark text-center">

                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th width="180">Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($institutes as $institute)

                                <tr>

                                    <td class="text-center">
                                        {{ $institute->id }}
                                    </td>

                                    <td>
                                        {{ $institute->institute_name }}
                                    </td>

                                    <td class="text-center">
                                        {{ $institute->institute_code }}
                                    </td>

                                    <td>
                                        {{ $institute->location }}
                                    </td>

                                    <td class="text-center">

                                        @if($institute->status == 1)

                                            <span class="badge bg-success px-3 py-2">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge bg-danger px-3 py-2">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>

                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            <!-- Edit Button -->
                                            <a href="{{ route('institutes.edit', $institute->id) }}"
                                                class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <!-- Delete Button -->
                                            <form action="{{ route('institutes.destroy', $institute->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure want to delete?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center text-danger fw-bold py-4">
                                        No Record Found
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">

                    {{ $institutes->appends(['search' => request('search')])->links() }}

                </div>

            </div>

        </div>

    </div>

@endsection