@extends('admin.layouts.app')

@section('title', 'Add Quiz')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Add New Quiz</h1>
        
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.quizzes.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="type" class="form-label">Quiz Type</label>
                        <select class="form-control" id="type" name="type" required>
                            <option value="multiple_choice">Multiple Choice</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="question_en" class="form-label">Question (English)</label>
                        <textarea class="form-control" id="question_en" name="question_en" 
                                  rows="3" required>{{ old('question_en') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="question_ar" class="form-label">Question (Arabic)</label>
                        <textarea class="form-control" id="question_ar" name="question_ar" 
                                  rows="3" required>{{ old('question_ar') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Choices</label>
                        <div id="choices-container">
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="choices[]" 
                                       placeholder="Choice 1" required>
                                <button class="btn btn-outline-danger remove-choice" type="button">Remove</button>
                            </div>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="choices[]" 
                                       placeholder="Choice 2" required>
                                <button class="btn btn-outline-danger remove-choice" type="button">Remove</button>
                            </div>
                        </div>
                        <button class="btn btn-outline-primary mt-2" type="button" id="add-choice">
                            Add Choice
                        </button>
                    </div>
                    
                    <div class="mb-3">
                        <label for="correct_answer" class="form-label">Correct Answer</label>
                        <input type="text" class="form-control" id="correct_answer" name="correct_answer" 
                               value="{{ old('correct_answer') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input type="text" class="form-control" id="category" name="category" 
                               value="{{ old('category') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary">Save Quiz</button>
                        <a href="{{ route('admin.quizzes.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('choices-container');
    const addButton = document.getElementById('add-choice');
    
    addButton.addEventListener('click', function() {
        const newInputGroup = document.createElement('div');
        newInputGroup.className = 'input-group mb-2';
        newInputGroup.innerHTML = `
            <input type="text" class="form-control" name="choices[]" placeholder="Choice" required>
            <button class="btn btn-outline-danger remove-choice" type="button">Remove</button>
        `;
        container.appendChild(newInputGroup);
        
        // Add event listener to the new remove button
        newInputGroup.querySelector('.remove-choice').addEventListener('click', function() {
            container.removeChild(newInputGroup);
        });
    });
    
    // Add event listeners to existing remove buttons
    document.querySelectorAll('.remove-choice').forEach(button => {
        button.addEventListener('click', function() {
            container.removeChild(this.closest('.input-group'));
        });
    });
});
</script>
@endsection
@endsection