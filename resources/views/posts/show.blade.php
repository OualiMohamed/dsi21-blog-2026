@extends('layouts.app')

@section('content')
    @if (Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif
    <h2>Post details</h2>
    <div class="card mb-3">
        <img src="{{ $post->image }}" class="card-img-top" alt="{{ $post->title }}">
        <div class="card-body">
            <h5 class="card-title">{{ $post->title }}
                <span class="badge bg-secondary">{{ $post->category->name }}</span>
            </h5>
            <p class="card-text">Author: {{ $post->user->name }}</p>
            <p class="card-text">{{ $post->content }}</p>
            <p class="card-text">
                <small class="text-muted">Published on {{ $post->created_at->format('F j, Y') }}</small>
            </p>
        </div>
    </div>
@endsection
