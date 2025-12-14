@extends('layouts.app')

@section('title', __('app.blog_title'))

@section('content')
<div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
        <div class="sidebar">
            <h5 class="text-dark-soft fw-bold mb-4">
                {{ __('categories.title') }}
            </h5>
            <div class="d-grid gap-2">
                <a href="{{ route('home') }}" class="btn btn-primary-soft rounded-pill">
                    {{ __('categories.all') }}
                </a>
                @foreach($categories as $category)
                <a href="{{ route('posts.by-category', $category->slug) }}"
                    class="btn btn-outline-primary-soft rounded-pill d-flex justify-content-between align-items-center category-btn">
                    {{ $category->name }}
                    <span class="badge bg-primary-soft rounded-pill">{{ $category->posts_count }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Posts Grid -->
    <div class="col-lg-9 col-md-8">
        @if($posts->count() > 0)
        <div class="row g-4">
            @foreach($posts as $index => $post)
            <div class="col-lg-{{ $index == 0 ? '12' : '6' }} col-md-12">
                <div class="card post-card">
                    @if($post->image)
                    <div class="{{ $index == 0 ? 'ratio ratio-21x9' : 'ratio ratio-16x9' }} bg-light">
                        <img src="{{ asset('storage/' . $post->image) }}"
                            class="object-fit-cover"
                            alt="{{ $post->title }}">
                    </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-dark-soft {{ $index == 0 ? 'fs-3' : 'fs-5' }} fw-bold">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark-soft">
                                {{ $post->title }}
                            </a>
                        </h5>

                        <p class="card-text text-muted mb-3">
                            {{ Str::limit(strip_tags($post->body), $index == 0 ? 300 : 150) }}
                        </p>

                        <div class="mt-auto">
                            <!-- Removed date and user info -->
                            <a href="{{ route('posts.show', $post->slug) }}"
                                class="btn btn-custom btn-primary-soft w-100">
                                {{ __('posts.read_more') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
        @endif
        @else
        <div class="card text-center p-5">
            <div class="card-body">
                <h3 class="text-dark-soft mb-3">{{ __('posts.no_posts') }}</h3>
                <p class="text-muted">{{ __('posts.no_posts_message') }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
