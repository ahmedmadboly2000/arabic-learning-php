@extends('admin.layouts.app')

@section('title', 'Vocabulary Management')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Vocabulary Management</h1>
            <a href="{{ route('admin.vocabulary.create') }}" class="btn btn-primary">
                Add New Vocabulary
            </a>
        </div>

        <!-- Search and Filter -->
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.vocabulary.index') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search word or translation..." 
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                <!-- Categories would be populated dynamically -->
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary">Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Vocabulary Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Word</th>
                                <th>Translation</th>
                                <th>Category</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vocabularies as $vocabulary)
                            <tr>
                                <td>{{ $vocabulary->word }}</td>
                                <td>{{ $vocabulary->translation }}</td>
                                <td>{{ $vocabulary->category }}</td>
                                <td>
                                    @if($vocabulary->image)
                                        <img src="{{ Storage::url($vocabulary->image) }}" 
                                             alt="{{ $vocabulary->word }}" 
                                             width="50" height="50">
                                    @else
                                        No image
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.vocabulary.show', $vocabulary) }}" 
                                       class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('admin.vocabulary.edit', $vocabulary) }}" 
                                       class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.vocabulary.destroy', $vocabulary) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No vocabulary items found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                {{ $vocabularies->links() }}
            </div>
        </div>
    </div>
</div>
@endsection