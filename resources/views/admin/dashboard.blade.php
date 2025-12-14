@extends('layouts.admin')

@section('title', __('admin.dashboard'))
@section('page-title', __('admin.dashboard'))

@section('content')
<div class="row g-4">
    <!-- Recent Posts -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden h-100">
            <div class="card-header bg-primary-green text-white fw-bold py-3">
                <i class="fas fa-file-alt me-2"></i>{{ __('admin.recent_posts') }}
            </div>
            <div class="card-body p-3">
                @if($recentPosts->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($recentPosts as $post)
                    <a href="{{ route('admin.posts.edit', $post) }}"
                        class="list-group-item list-group-item-action rounded-2 mb-2 border-0 d-flex justify-content-between align-items-center py-3 px-3 hover-effect">
                        <div>
                            <strong class="text-dark-green">{{ Str::limit($post->title, 50) }}</strong>
                            <br>
                            <small class="text-muted">{{ $post->published_at->format('M d, Y') }}</small>
                        </div>
                        <span class="badge bg-light text-dark rounded-pill">{{ $post->comments_count }}</span>
                    </a>
                    @endforeach
                </div>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-green btn-sm mt-3 w-100 py-2">
                    <i class="fas fa-eye me-1"></i>{{ __('admin.view_all_posts') }}
                </a>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                    <h5 class="text-dark-green">{{ __('admin.no_posts_yet') }}</h5>
                    <p class="text-muted">{{ __('admin.get_started_create_post') }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Comments -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden h-100">
            <div class="card-header bg-primary-green text-white fw-bold py-3">
                <i class="fas fa-comments me-2"></i>{{ __('admin.recent_comments') }}
            </div>
            <div class="card-body p-3">
                @if($recentComments->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($recentComments as $comment)
                    <div class="list-group-item rounded-2 mb-2 border-0 py-3 px-3 hover-effect">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong class="text-dark-green">{{ Str::limit($comment->author_name, 30) }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($comment->content, 60) }}</small>
                            </div>
                            <span class="badge bg-light text-dark rounded-pill">{{ Str::limit($comment->post->title, 20) }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                    <h5 class="text-dark-green">{{ __('admin.no_comments_yet') }}</h5>
                    <!-- <p class="text-muted">{{ __('admin.no_comments_message') }}</p> -->
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


@endsection
