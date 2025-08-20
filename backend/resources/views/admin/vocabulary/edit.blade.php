@extends('admin.layouts.app')

@section('title', 'Edit Vocabulary')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Edit Vocabulary</h1>
        
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.vocabulary.update', $vocabulary) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="word" class="form-label">Arabic Word</label>
                        <input type="text" class="form-control" id="word" name="word" 
                               value="{{ old('word', $vocabulary->word) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="translation" class="form-label">English Translation</label>
                        <input type="text" class="form-control" id="translation" name="translation" 
                               value="{{ old('translation', $vocabulary->translation) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category" 
                               value="{{ old('category', $vocabulary->category) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" 
                               accept="image/*">
                        @if($vocabulary->image)
                            <div class="mt-2">
                                <p>Current image:</p>
                                <img src="{{ Storage::url($vocabulary->image) }}" 
                                     alt="{{ $vocabulary->word }}" 
                                     width="100" height="100">
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="voice_ar" class="form-label">Arabic Pronunciation Audio</label>
                        <input type="file" class="form-control" id="voice_ar" name="voice_ar" 
                               accept="audio/*">
                        @if($vocabulary->voice_ar)
                            <div class="mt-2">
                                <p>Current Arabic audio:</p>
                                <audio controls>
                                    <source src="{{ Storage::url($vocabulary->voice_ar) }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="voice_en" class="form-label">English Pronunciation Audio</label>
                        <input type="file" class="form-control" id="voice_en" name="voice_en" 
                               accept="audio/*">
                        @if($vocabulary->voice_en)
                            <div class="mt-2">
                                <p>Current English audio:</p>
                                <audio controls>
                                    <source src="{{ Storage::url($vocabulary->voice_en) }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Update Vocabulary</button>
                        <a href="{{ route('admin.vocabulary.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection