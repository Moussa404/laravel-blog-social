@extends('layouts.app')

@section('title', $user->name . '\'s Profile')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">Member since {{ $user->created_at->format('F Y') }}</p>
                
                <div class="row text-center">
                    <div class="col-6">
                        <h5>{{ $user->posts->count() }}</h5>
                        <small class="text-muted">Posts</small>
                    </div>
                    <div class="col-6">
                        <h5>{{ $user->likes->count() }}</h5>
                        <small class="text-muted">Likes Given</small>
                    </div>
                </div>
                @auth
                <div class="row text-center mt-2">
                    @if($user->id == Auth::id())
                    <div class="col-12">
                        <a href="/settings" class="btn btn-primary">
                            Settings
                        </a>
                    </div>
                    @else 
                        <livewire:FriendButton :user="$user"/>
                    @endif
                </div>
                @endauth
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <h4>{{ $user->name }}'s Posts</h4>
        
        @forelse($user->getVisiblePosts(Auth::user()) as $post)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                        @auth
                            @if($post->user_id === Auth::id())
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('posts.edit', $post) }}">Edit</a></li>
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
                                <span class="btn btn-sm btn-outline-secondary disabled me-2">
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
                    <p>{{ $user->name }} hasn't shared anything yet.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection 