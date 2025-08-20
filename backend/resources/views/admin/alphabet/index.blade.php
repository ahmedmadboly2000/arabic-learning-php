@extends('admin.layouts.app')

@section('title', 'Alphabet Management')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Alphabet Management</h1>
            <a href="{{ route('admin.alphabet.create') }}" class="btn btn-primary">
                Add New Letter
            </a>
        </div>

        <!-- Alphabet Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Letter</th>
                                <th>English Name</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($letters as $letter)
                            <tr>
                                <td style="font-size: 2rem;">{{ $letter->letter }}</td>
                                <td>{{ $letter->name_en }}</td>
                                <td>
                                    @if($letter->image)
                                        <img src="{{ Storage::url($letter->image) }}" 
                                             alt="{{ $letter->name_en }}" 
                                             width="50" height="50">
                                    @else
                                        No image
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.alphabet.show', $letter) }}" 
                                       class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('admin.alphabet.edit', $letter) }}" 
                                       class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.alphabet.destroy', $letter) }}" 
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
                                <td colspan="4" class="text-center">No alphabet letters found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                {{ $letters->links() }}
            </div>
        </div>
    </div>
</div>
@endsection