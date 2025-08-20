@extends('admin.layouts.app')

@section('title', 'Edit Alphabet Letter')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Edit Alphabet Letter</h1>
        
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.alphabet.update', $alphabetLetter) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="letter" class="form-label">Arabic Letter</label>
                        <input type="text" class="form-control" id="letter" name="letter" 
                               value="{{ old('letter', $alphabetLetter->letter) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="name_en" class="form-label">English Name</label>
                        <input type="text" class="form-control" id="name_en" name="name_en" 
                               value="{{ old('name_en', $alphabetLetter->name_en) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" 
                               accept="image/*">
                        @if($alphabetLetter->image)
                            <div class="mt-2">
                                <p>Current image:</p>
                                <img src="{{ Storage::url($alphabetLetter->image) }}" 
                                     alt="{{ $alphabetLetter->name_en }}" 
                                     width="100" height="100">
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="voice_ar" class="form-label">Arabic Pronunciation Audio</label>
                        <input type="file" class="form-control" id="voice_ar" name="voice_ar" 
                               accept="audio/*">
                        @if($alphabetLetter->voice_ar)
                            <div class="mt-2">
                                <p>Current Arabic audio:</p>
                                <audio controls>
                                    <source src="{{ Storage::url($alphabetLetter->voice_ar) }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="voice_en" class="form-label">English Pronunciation Audio</label>
                        <input type="file" class="form-control" id="voice_en" name="voice_en" 
                               accept="audio/*">
                        @if($alphabetLetter->voice_en)
                            <div class="mt-2">
                                <p>Current English audio:</p>
                                <audio controls>
                                    <source src="{{ Storage::url($alphabetLetter->voice_en) }}" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                </audio>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Update Letter</button>
                        <a href="{{ route('admin.alphabet.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection