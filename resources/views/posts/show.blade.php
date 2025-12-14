@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
        <div class="sidebar">
            <h5 class="text-dark-soft fw-bold mb-4">
                {{ __('categories.title') }}
            </h5>
            @if($categories->count() > 0)
            <div class="d-grid gap-2">
                @foreach($categories as $category)
                <a href="{{ route('posts.by-category', $category->slug) }}"
                    class="btn btn-outline-primary-soft rounded-pill d-flex justify-content-between align-items-center category-btn">
                    {{ $category->name }}
                    <span class="badge bg-primary-soft rounded-pill">{{ $category->posts_count }}</span>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9 col-md-8">
        <article class="card shadow-sm">
            @if($post->image)
            <div class="ratio ratio-21x9 bg-light">
                <img src="{{ asset('storage/' . $post->image) }}"
                    class="object-fit-cover"
                    alt="{{ $post->title }}">
            </div>
            @endif

            <div class="card-body">
                <header class="mb-4">
                    <h1 class="text-dark-soft">{{ $post->title }}</h1>
                    <!-- Removed date, author, and category info -->
                </header>

                <div class="post-content mb-5">
                    {!! nl2br(e($post->body)) !!}
                </div>

                <!-- Comments Section -->
                <section class="mt-5">
                    <h3 class="text-dark-soft mb-4">{{ __('comments.title') }} ({{ $post->comments->count() }})</h3>

                    @if($post->comments->count() > 0)
                    <div class="comments-list mb-4">
                        @foreach($post->comments as $comment)
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title mb-2">{{ $comment->author_name }}</h6>
                                <p class="card-text">{{ $comment->content }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="alert alert-info">
                        {{ __('comments.no_comments') }}
                    </div>
                    @endif

                    <!-- Add Comment Form -->
                    <div class="mt-4">
                        <h4 class="text-dark-soft">{{ __('comments.add_comment') }}</h4>

                        @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('comments.store', $post) }}" class="mt-3">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="author_name" class="form-label">{{ __('comments.name') }}</label>
                                    <input type="text" class="form-control" id="author_name" name="author_name"
                                        value="{{ old('author_name') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="author_email" class="form-label">{{ __('comments.email') }}</label>
                                    <input type="email" class="form-control" id="author_email" name="author_email"
                                        value="{{ old('author_email') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label">{{ __('comments.comment') }}</label>
                                <textarea class="form-control" id="content" name="content" rows="5"
                                    required>{{ old('content') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-custom btn-primary-soft">
                                {{ __('comments.submit') }}
                            </button>
                        </form>
                    </div>
                </section>
            </div>
        </article>
    </div>
</div>
@endsection
