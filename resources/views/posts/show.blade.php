@extends('layouts.app')

@section('content')
    @if (Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif
    <h2>Post details</h2>
    <div class="card mb-3">
        @if (Str::startsWith($post->image, 'http') || $post->image === null)
            <img src="{{ asset('storage/posts/no_image_available.png') }}" class="card-img-top" alt="{{ $post->title }}">
        @else 
            <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}">
        @endif
        <div class="card-body">
            <h5 class="card-title">{{ $post->title }}
                <span class="badge bg-secondary">{{ $post->category->name }}</span>
            </h5>
            <p class="card-text">Tags: 
                @foreach ($post->tags as $tag)
                    <span class="badge bg-info">#{{ $tag->name }}</span>
                @endforeach
            </p>
            <p class="card-text">Author: {{ $post->user->name }}</p>
            <p class="card-text">{{ $post->content }}</p>
            <p class="card-text">
                <small class="text-muted">Published on {{ $post->created_at->format('F j, Y') }}</small>
            </p>
        </div>
    </div>
@endsection
