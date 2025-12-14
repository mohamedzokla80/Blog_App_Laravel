@extends('layouts.app')

@section('title', 'Posts in ' . $category->name)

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
                @foreach($categories as $cat)
                <a href="{{ route('posts.by-category', $cat->slug) }}"
                    class="btn {{ $cat->id === $category->id ? 'btn-primary-soft' : 'btn-outline-primary-soft' }} rounded-pill d-flex justify-content-between align-items-center category-btn">
                    {{ $cat->name }}
                    <span class="badge {{ $cat->id === $category->id ? 'bg-white text-dark-soft' : 'bg-primary-soft' }} rounded-pill">{{ $cat->posts_count }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9 col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-dark-soft">{{ __('categories.posts_in') }} "{{ $category->name }}"</h1>
            <span class="badge bg-primary-soft fs-6">{{ $posts->total() }} {{ __('posts.posts') }}</span>
        </div>

        @if($posts->count() > 0)
        <div class="row g-4">
            @foreach($posts as $index => $post)
            <div class="col-lg-6 col-md-12">
                <div class="card post-card">
                    @if($post->image)
                    <div class="ratio ratio-16x9 bg-light">
                        <img src="{{ asset('storage/' . $post->image) }}"
                            class="object-fit-cover"
                            alt="{{ $post->title }}">
                    </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-dark-soft">
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark-soft">
                                {{ $post->title }}
                            </a>
                        </h5>

                        <!-- Removed date, user, and icons -->

                        <p class="card-text text-muted">{{ Str::limit(strip_tags($post->body), 150) }}</p>

                        <div class="mt-auto">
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
                <h3 class="text-dark-soft mb-3">{{ __('posts.no_posts_in_category') }}</h3>
                <p class="text-muted">{{ __('posts.no_posts_in_category_message') }}</p>
                <a href="{{ route('home') }}" class="btn btn-custom btn-primary-soft">
                    {{ __('posts.browse_all_posts') }}
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
