@extends('layouts.app')

@section('title','Institutes')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="mb-0">Institutes</h4>

        <a href="{{ route('institutes.create') }}"
           class="btn btn-success">
            Add Institute
        </a>

    </div>

    <div class="card-body">

        <!-- Search Form -->
        <form method="GET"
              action="{{ route('institutes.index') }}"
              class="row mb-3">

            <div class="col-md-4">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search by Name or Location"
                       value="{{ request('search') }}">

            </div>

            <div class="col-md-2">

                <button type="submit"
                        class="btn btn-primary">

                    Search

                </button>

                <a href="{{ route('institutes.index') }}"
                   class="btn btn-secondary">

                    Reset

                </a>

            </div>

        </form>

        <!-- Table -->

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th width="150">Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($institutes as $institute)

                <tr>

                    <td>{{ $institute->id }}</td>

                    <td>{{ $institute->institute_name }}</td>

                    <td>{{ $institute->institute_code }}</td>

                    <td>{{ $institute->location }}</td>

                    <td>

                        @if($institute->status == 1)

                            <span class="badge bg-success">
                                Active
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Inactive
                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('institutes.edit',$institute->id) }}"
                           class="btn btn-warning btn-sm">

                           Edit

                        </a>

                        <!-- Delete -->

                        <form action="{{ route('institutes.destroy',$institute->id) }}"
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirm('Are you sure want to delete?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center">

                        No Record Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        <!-- Pagination -->

        <div class="d-flex justify-content-center">

            {{ $institutes->appends(['search' => request('search')])->links() }}

        </div>

    </div>

</div>

@endsection