# Laravel Admin Dashboard for Arabic Learning App

## Dashboard Structure

```
resources/
├── views/
│   ├── admin/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── vocabulary/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── alphabet/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── quizzes/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── arrange-sentences/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   └── media/
│   │       └── index.blade.php
```

## Main Layout

File: `resources/views/admin/layouts/app.blade.php`

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Arabic Learning Admin')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h4>Arabic Learning Admin</h4>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                       href="{{ route('admin.dashboard') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.vocabulary.*') ? 'active' : '' }}" 
                       href="{{ route('admin.vocabulary.index') }}">
                        Vocabulary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.alphabet.*') ? 'active' : '' }}" 
                       href="{{ route('admin.alphabet.index') }}">
                        Alphabet
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.quizzes.*') ? 'active' : '' }}" 
                       href="{{ route('admin.quizzes.index') }}">
                        Quizzes
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.arrange-sentences.*') ? 'active' : '' }}" 
                       href="{{ route('admin.arrange-sentences.index') }}">
                        Arrange Sentences
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}" 
                       href="{{ route('admin.media.index') }}">
                        Media Library
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content flex-grow-1">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand navbar-light bg-light">
                <div class="container-fluid">
                    <span class="navbar-brand">Admin Panel</span>
                    <div class="d-flex">
                        <span class="navbar-text">
                            Welcome, {{ Auth::user()->name }}
                        </span>
                    </div>
                </div>
            </nav>

            <!-- Content -->
            <div class="container-fluid mt-4">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
```

## Dashboard Page

File: `resources/views/admin/dashboard.blade.php`

```html
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Dashboard</h1>
        <p>Welcome to the Arabic Learning Admin Dashboard</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Vocabulary Items</div>
            <div class="card-body">
                <h5 class="card-title">{{ $stats['total_vocabulary'] }}</h5>
                <p class="card-text">Total vocabulary words</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Quizzes</div>
            <div class="card-body">
                <h5 class="card-title">{{ $stats['total_quizzes'] }}</h5>
                <p class="card-text">Total quizzes</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-header">Categories</div>
            <div class="card-body">
                <h5 class="card-title">{{ $stats['categories'] }}</h5>
                <p class="card-text">Vocabulary categories</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Alphabet Letters</div>
            <div class="card-body">
                <h5 class="card-title">28</h5>
                <p class="card-text">Arabic alphabet letters</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Recent Activity</h5>
            </div>
            <div class="card-body">
                <p>No recent activity to display.</p>
            </div>
        </div>
    </div>
</div>
@endsection
```

## Vocabulary Management

### Vocabulary Index Page

File: `resources/views/admin/vocabulary/index.blade.php`

```html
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
```

### Create Vocabulary Page

File: `resources/views/admin/vocabulary/create.blade.php`

```html
@extends('admin.layouts.app')

@section('title', 'Add New Vocabulary')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Add New Vocabulary</h1>
        
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.vocabulary.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="word" class="form-label">Arabic Word</label>
                                <input type="text" class="form-control @error('word') is-invalid @enderror" 
                                       id="word" name="word" value="{{ old('word') }}" required>
                                @error('word')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="translation" class="form-label">English Translation</label>
                                <input type="text" class="form-control @error('translation') is-invalid @enderror" 
                                       id="translation" name="translation" value="{{ old('translation') }}" required>
                                @error('translation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-control @error('category') is-invalid @enderror" 
                                        id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Animals" {{ old('category') == 'Animals' ? 'selected' : '' }}>Animals</option>
                                    <option value="Fruits and Vegetables" {{ old('category') == 'Fruits and Vegetables' ? 'selected' : '' }}>Fruits and Vegetables</option>
                                    <option value="Colors" {{ old('category') == 'Colors' ? 'selected' : '' }}>Colors</option>
                                    <option value="Body Parts" {{ old('category') == 'Body Parts' ? 'selected' : '' }}>Body Parts</option>
                                    <option value="Daily Verbs" {{ old('category') == 'Daily Verbs' ? 'selected' : '' }}>Daily Verbs</option>
                                    <option value="School Supplies" {{ old('category') == 'School Supplies' ? 'selected' : '' }}>School Supplies</option>
                                    <option value="Emotions" {{ old('category') == 'Emotions' ? 'selected' : '' }}>Emotions</option>
                                    <option value="Places" {{ old('category') == 'Places' ? 'selected' : '' }}>Places</option>
                                    <option value="Professions" {{ old('category') == 'Professions' ? 'selected' : '' }}>Professions</option>
                                    <option value="Transportation" {{ old('category') == 'Transportation' ? 'selected' : '' }}>Transportation</option>
                                    <option value="Weather" {{ old('category') == 'Weather' ? 'selected' : '' }}>Weather</option>
                                    <option value="Shapes" {{ old('category') == 'Shapes' ? 'selected' : '' }}>Shapes</option>
                                    <option value="Numbers" {{ old('category') == 'Numbers' ? 'selected' : '' }}>Numbers</option>
                                    <option value="Family" {{ old('category') == 'Family' ? 'selected' : '' }}>Family</option>
                                    <option value="Days of the Week" {{ old('category') == 'Days of the Week' ? 'selected' : '' }}>Days of the Week</option>
                                    <option value="Months of the Year" {{ old('category') == 'Months of the Year' ? 'selected' : '' }}>Months of the Year</option>
                                    <option value="Time" {{ old('category') == 'Time' ? 'selected' : '' }}>Time</option>
                                    <option value="Adjectives" {{ old('category') == 'Adjectives' ? 'selected' : '' }}>Adjectives</option>
                                    <option value="Home Items" {{ old('category') == 'Home Items' ? 'selected' : '' }}>Home Items</option>
                                    <option value="Technology" {{ old('category') == 'Technology' ? 'selected' : '' }}>Technology</option>
                                    <option value="Islamic Terms" {{ old('category') == 'Islamic Terms' ? 'selected' : '' }}>Islamic Terms</option>
                                    <option value="Classroom Instructions" {{ old('category') == 'Classroom Instructions' ? 'selected' : '' }}>Classroom Instructions</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload an image for this vocabulary item (optional)</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="voice_ar" class="form-label">Arabic Audio</label>
                                <input type="file" class="form-control @error('voice_ar') is-invalid @enderror" 
                                       id="voice_ar" name="voice_ar">
                                @error('voice_ar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload Arabic pronunciation audio (optional)</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="voice_en" class="form-label">English Audio</label>
                                <input type="file" class="form-control @error('voice_en') is-invalid @enderror" 
                                       id="voice_en" name="voice_en">
                                @error('voice_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload English pronunciation audio (optional)</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.vocabulary.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Vocabulary</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
```

### Edit Vocabulary Page

File: `resources/views/admin/vocabulary/edit.blade.php`

```html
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
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="word" class="form-label">Arabic Word</label>
                                <input type="text" class="form-control @error('word') is-invalid @enderror" 
                                       id="word" name="word" value="{{ old('word', $vocabulary->word) }}" required>
                                @error('word')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="translation" class="form-label">English Translation</label>
                                <input type="text" class="form-control @error('translation') is-invalid @enderror" 
                                       id="translation" name="translation" value="{{ old('translation', $vocabulary->translation) }}" required>
                                @error('translation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-control @error('category') is-invalid @enderror" 
                                        id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Animals" {{ old('category', $vocabulary->category) == 'Animals' ? 'selected' : '' }}>Animals</option>
                                    <option value="Fruits and Vegetables" {{ old('category', $vocabulary->category) == 'Fruits and Vegetables' ? 'selected' : '' }}>Fruits and Vegetables</option>
                                    <option value="Colors" {{ old('category', $vocabulary->category) == 'Colors' ? 'selected' : '' }}>Colors</option>
                                    <option value="Body Parts" {{ old('category', $vocabulary->category) == 'Body Parts' ? 'selected' : '' }}>Body Parts</option>
                                    <option value="Daily Verbs" {{ old('category', $vocabulary->category) == 'Daily Verbs' ? 'selected' : '' }}>Daily Verbs</option>
                                    <option value="School Supplies" {{ old('category', $vocabulary->category) == 'School Supplies' ? 'selected' : '' }}>School Supplies</option>
                                    <option value="Emotions" {{ old('category', $vocabulary->category) == 'Emotions' ? 'selected' : '' }}>Emotions</option>
                                    <option value="Places" {{ old('category', $vocabulary->category) == 'Places' ? 'selected' : '' }}>Places</option>
                                    <option value="Professions" {{ old('category', $vocabulary->category) == 'Professions' ? 'selected' : '' }}>Professions</option>
                                    <option value="Transportation" {{ old('category', $vocabulary->category) == 'Transportation' ? 'selected' : '' }}>Transportation</option>
                                    <option value="Weather" {{ old('category', $vocabulary->category) == 'Weather' ? 'selected' : '' }}>Weather</option>
                                    <option value="Shapes" {{ old('category', $vocabulary->category) == 'Shapes' ? 'selected' : '' }}>Shapes</option>
                                    <option value="Numbers" {{ old('category', $vocabulary->category) == 'Numbers' ? 'selected' : '' }}>Numbers</option>
                                    <option value="Family" {{ old('category', $vocabulary->category) == 'Family' ? 'selected' : '' }}>Family</option>
                                    <option value="Days of the Week" {{ old('category', $vocabulary->category) == 'Days of the Week' ? 'selected' : '' }}>Days of the Week</option>
                                    <option value="Months of the Year" {{ old('category', $vocabulary->category) == 'Months of the Year' ? 'selected' : '' }}>Months of the Year</option>
                                    <option value="Time" {{ old('category', $vocabulary->category) == 'Time' ? 'selected' : '' }}>Time</option>
                                    <option value="Adjectives" {{ old('category', $vocabulary->category) == 'Adjectives' ? 'selected' : '' }}>Adjectives</option>
                                    <option value="Home Items" {{ old('category', $vocabulary->category) == 'Home Items' ? 'selected' : '' }}>Home Items</option>
                                    <option value="Technology" {{ old('category', $vocabulary->category) == 'Technology' ? 'selected' : '' }}>Technology</option>
                                    <option value="Islamic Terms" {{ old('category', $vocabulary->category) == 'Islamic Terms' ? 'selected' : '' }}>Islamic Terms</option>
                                    <option value="Classroom Instructions" {{ old('category', $vocabulary->category) == 'Classroom Instructions' ? 'selected' : '' }}>Classroom Instructions</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload an image for this vocabulary item (optional)</div>
                                
                                @if($vocabulary->image)
                                    <div class="mt-2">
                                        <p>Current image:</p>
                                        <img src="{{ Storage::url($vocabulary->image) }}" 
                                             alt="{{ $vocabulary->word }}" 
                                             width="100" height="100">
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="voice_ar" class="form-label">Arabic Audio</label>
                                <input type="file" class="form-control @error('voice_ar') is-invalid @enderror" 
                                       id="voice_ar" name="voice_ar">
                                @error('voice_ar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload Arabic pronunciation audio (optional)</div>
                                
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
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="voice_en" class="form-label">English Audio</label>
                                <input type="file" class="form-control @error('voice_en') is-invalid @enderror" 
                                       id="voice_en" name="voice_en">
                                @error('voice_en')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload English pronunciation audio (optional)</div>
                                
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
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.vocabulary.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Vocabulary</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
```

## Admin CSS

File: `public/css/admin.css`

```css
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background-color: #343a40;
    padding: 20px 0;
    overflow-y: auto;
}

.sidebar-header {
    padding: 0 20px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 20px;
}

.sidebar-header h4 {
    color: #fff;
    margin: 0;
}

.sidebar .nav-link {
    color: rgba(255, 255, 255, 0.75);
    padding: 10px 20px;
    border-radius: 0;
    transition: all 0.3s;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    color: #fff;
    background-color: rgba(255, 255, 255, 0.1);
}

.main-content {
    margin-left: 250px;
    min-height: 100vh;
}

.navbar {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.table th {
    border-top: none;
    border-bottom: 2px solid #dee2e6;
}

.btn {
    border-radius: 0.375rem;
}

.form-control, .form-select {
    border-radius: 0.375rem;
}

@media (max-width: 768px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    
    .main-content {
        margin-left: 0;
    }
}
```

## Admin JavaScript

File: `public/js/admin.js`

```javascript
// Admin panel JavaScript functionality

document.addEventListener('DOMContentLoaded', function() {
    // Confirm before deleting
    const deleteButtons = document.querySelectorAll('form button[type="submit"]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.closest('form').method === 'POST' && 
                this.closest('form').querySelector('input[name="_method"]') && 
                this.closest('form').querySelector('input[name="_method"]').value === 'DELETE') {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                }
            }
        });
    });
    
    // Image preview functionality
    const imageInputs = document.querySelectorAll('input[type="file"][name$="image"]');
    imageInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Find the image preview element
                    const preview = input.closest('.mb-3').querySelector('img');
                    if (preview) {
                        preview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Audio file validation
    const audioInputs = document.querySelectorAll('input[type="file"][name*="voice"]');
    audioInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileType = file.type;
                const validTypes = ['audio/mpeg', 'audio/mp3', 'audio/wav', 'audio/ogg'];
                
                if (!validTypes.includes(fileType)) {
                    alert('Please select a valid audio file (MP3, WAV, or OGG).');
                    e.target.value = '';
                    return;
                }
                
                const fileSize = file.size / 1024 / 1024; // in MB
                if (fileSize > 5) {
                    alert('File size exceeds 5MB limit. Please select a smaller file.');
                    e.target.value = '';
                    return;
                }
            }
        });
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
});