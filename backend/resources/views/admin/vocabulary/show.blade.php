@extends('admin.layouts.app')

@section('title', 'View Vocabulary')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>View Vocabulary</h1>
        
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th>Arabic Word:</th>
                                <td>{{ $vocabulary->word }}</td>
                            </tr>
                            <tr>
                                <th>English Translation:</th>
                                <td>{{ $vocabulary->translation }}</td>
                            </tr>
                            <tr>
                                <th>Category:</th>
                                <td>{{ $vocabulary->category }}</td>
                            </tr>
                            <tr>
                                <th>Created At:</th>
                                <td>{{ $vocabulary->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At:</th>
                                <td>{{ $vocabulary->updated_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        @if($vocabulary->image)
                            <div class="mb-3">
                                <label class="form-label">Image:</label>
                                <br>
                                <img src="{{ Storage::url($vocabulary->image) }}" 
                                     alt="{{ $vocabulary->word }}" 
                                     class="img-fluid">
                            </div>
                        @endif
                        
                        @if($vocabulary->voice_ar)
                            <div class="mb-3">
                                <label class="form-label">Arabic Pronunciation:</label>
                                <br>
                                <audio controls>
                                    <source src="{{ Storage::url($vocabulary->voice_ar) }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        @endif
                        
                        @if($vocabulary->voice_en)
                            <div class="mb-3">
                                <label class="form-label">English Pronunciation:</label>
                                <br>
                                <audio controls>
                                    <source src="{{ Storage::url($vocabulary->voice_en) }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        @endif
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('admin.vocabulary.edit', $vocabulary) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('admin.vocabulary.index') }}" class="btn btn-secondary">Back to List</a>
                    
                    <form action="{{ route('admin.vocabulary.destroy', $vocabulary) }}" 
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure you want to delete this vocabulary item?')">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection