@extends('admin.layouts.app')

@section('title', 'Add Vocabulary')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Add New Vocabulary</h1>
        
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.vocabulary.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="word" class="form-label">Arabic Word</label>
                        <input type="text" class="form-control" id="word" name="word" 
                               value="{{ old('word') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="translation" class="form-label">English Translation</label>
                        <input type="text" class="form-control" id="translation" name="translation" 
                               value="{{ old('translation') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category" 
                               value="{{ old('category') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" 
                               accept="image/*">
                    </div>
                    
                    <div class="mb-3">
                        <label for="voice_ar" class="form-label">Arabic Pronunciation Audio</label>
                        <input type="file" class="form-control" id="voice_ar" name="voice_ar" 
                               accept="audio/*">
                    </div>
                    
                    <div class="mb-3">
                        <label for="voice_en" class="form-label">English Pronunciation Audio</label>
                        <input type="file" class="form-control" id="voice_en" name="voice_en" 
                               accept="audio/*">
                    </div>
                    
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Save Vocabulary</button>
                        <a href="{{ route('admin.vocabulary.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection