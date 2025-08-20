@extends('admin.layouts.app')

@section('title', 'Add Alphabet Letter')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Add New Alphabet Letter</h1>
        
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.alphabet.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="letter" class="form-label">Arabic Letter</label>
                        <input type="text" class="form-control" id="letter" name="letter" 
                               value="{{ old('letter') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="name_en" class="form-label">English Name</label>
                        <input type="text" class="form-control" id="name_en" name="name_en" 
                               value="{{ old('name_en') }}" required>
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
                        <button type="submit" class="btn btn-primary">Save Letter</button>
                        <a href="{{ route('admin.alphabet.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection