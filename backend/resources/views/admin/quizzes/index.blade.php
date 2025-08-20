@extends('admin.layouts.app')

@section('title', 'Quiz Management')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1>Quiz Management</h1>
            <a href="{{ route('admin.quizzes.create') }}" class="btn btn-primary">
                Add New Quiz
            </a>
        </div>

        <!-- Quiz Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($quizzes as $quiz)
                            <tr>
                                <td>{{ Str::limit($quiz->question_en, 50) }}</td>
                                <td>{{ $quiz->type }}</td>
                                <td>{{ $quiz->category }}</td>
                                <td>
                                    <a href="{{ route('admin.quizzes.show', $quiz) }}" 
                                       class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('admin.quizzes.edit', $quiz) }}" 
                                       class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('admin.quizzes.destroy', $quiz) }}" 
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
                                <td colspan="4" class="text-center">No quizzes found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                {{ $quizzes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection