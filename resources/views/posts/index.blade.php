@extends('layouts.app')

@section('content')
    @if (Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif
    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-3">New Post</a>
    <h2>Posts</h2>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Content</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr>
                    <th scope="row">{{ $post->id }}</th>
                    <td>{{ substr($post->title, 0, 50) }}...</td>
                    <td>{{ substr($post->content, 0, 100) }}...</td>
                    <td>{{ $post->category->name }}</td>
                    <td>
                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline-info">Show</a>
                        <a onclick="return confirm('Edit Post ?')"  href="{{ route('posts.edit', $post->id) }}" class="btn btn-outline-warning">Edit</a>
                        <form onsubmit="return confirm('Delete Post ?')" action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
