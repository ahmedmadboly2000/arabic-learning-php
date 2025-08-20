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