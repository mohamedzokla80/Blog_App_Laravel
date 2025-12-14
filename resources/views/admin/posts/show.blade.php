@extends('layouts.admin')

@section('title', 'Post Details')
@section('page-title', $post->title)

@section('page-actions')
<a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary-green">
    <i class="fas fa-edit me-1"></i>Edit Post
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}">
            @endif
            <div class="card-body">
                <h2 class="text-dark-green">{{ $post->title }}</h2>
                <div class="d-flex flex-wrap gap-3 text-muted mb-3">
                    <span>
                        <i class="fas fa-calendar me-1"></i>
                        {{ $post->published_at ? $post->published_at->format('M d, Y H:i') : 'Draft' }}
                    </span>
                    <span>
                        <i class="fas fa-user me-1"></i>
                        {{ $post->user->name }}
                    </span>
                    <span>
                        <i class="fas fa-tag me-1"></i>
                        {{ $post->category->name }}
                    </span>
                    <span>
                        <i class="fas fa-comments me-1"></i>
                        {{ $post->comments_count }} comments
                    </span>
                </div>
                <div class="post-content">
                    {!! nl2br(e($post->body)) !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-primary-green text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Post Information</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <strong>Status:</strong>
                        @if($post->published_at)
                        <span class="badge bg-success">Published</span>
                        @else
                        <span class="badge bg-warning">Draft</span>
                        @endif
                    </li>
                    <li class="list-group-item">
                        <strong>Created:</strong>
                        {{ $post->created_at->format('M d, Y H:i') }}
                    </li>
                    <li class="list-group-item">
                        <strong>Updated:</strong>
                        {{ $post->updated_at->format('M d, Y H:i') }}
                    </li>
                    <li class="list-group-item">
                        <strong>Slug:</strong>
                        <code>{{ $post->slug }}</code>
                    </li>
                </ul>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3 mt-4">
            <div class="card-header bg-primary-green text-white">
                <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Recent Comments</h5>
            </div>
            <div class="card-body">
                @if($post->comments->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($post->comments->take(3) as $comment)
                    <div class="list-group-item">
                        <strong>{{ $comment->author_name }}</strong>
                        <p class="mb-1">{{ Str::limit($comment->content, 60) }}</p>
                        <small class="text-muted">{{ $comment->created_at->format('M d, Y H:i') }}</small>
                    </div>
                    @endforeach
                </div>
                @if($post->comments->count() > 3)
                <a href="#" class="btn btn-outline-green btn-sm mt-2 w-100">
                    View all {{ $post->comments->count() }} comments
                </a>
                @endif
                @else
                <p class="text-muted mb-0">No comments yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
