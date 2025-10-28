@extends('layouts.app')

@section('title', 'Home')

@section('content')

@auth
<livewire:FriendRequests/>
@endauth
<div class="row">
    <div class="col-md-8">
        @auth
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      name="content" rows="3" placeholder="What's on your mind?" required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Image or Video (optional)</label>
                            <input type="file" class="form-control" name="media" accept="image/*,video/*">
                            @error('media')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Post</button>
                    </form>
                </div>
            </div>
        @endauth

        <h4>Posts</h4>
        
        @forelse($posts as $post)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="card-subtitle mb-1">
                                <a href="{{ route('profile', $post->user) }}" class="text-decoration-none">
                                    {{ $post->user->name }}
                                </a>
                            </h6>
                            <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                        </div>
                        @auth
                            @if($post->user_id === Auth::id())
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('posts.edit', $post) }}">Edit</a></li>
                                          <li>
                                            <form class='d-inline' method="POST" action="/post/{{$post->id}}/privacy">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="dropdown-item text-warning"> 
                                                    Change to {{$post->privacy == "public" ? "Private" : "Public" }}
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger" 
                                                        onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            @endif
                        @endauth
                    </div>
                    
                    <p class="card-text">{{ $post->content }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            @auth
                                    <livewire:likebutton :post="$post"/>
                            @else
                                <span class="btn btn-sm btn-outline-secondary disabled">
                                    <i class="fas fa-heart"></i>
                                    {{ $post->likes->count() }}
                                </span>
                            @endauth
                            
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-comment"></i> View
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="text-muted">No posts yet</h5>
                    <p>Be the first to share something!</p>
                </div>
            </div>
        @endforelse

        <div class="d-flex justify-content-center">
            {{ $posts->links() }}
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Welcome to Social Media</h5>
            </div>
            <div class="card-body">
                @guest
                    <p>Join our community to share your thoughts and connect with others!</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
                    </div>
                @else
                    <p>Welcome back, {{ Auth::user()->name }}!</p>
                    <div class="d-grid">
                        <a href="{{ route('profile', Auth::user()) }}" class="btn btn-outline-primary">View Profile</a>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection 
