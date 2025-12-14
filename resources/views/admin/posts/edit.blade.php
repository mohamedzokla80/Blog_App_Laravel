@extends('layouts.admin')

@section('title', 'Edit Post')
@section('page-title', 'Edit Post: ' . $post->title)

@section('content')
<div class="card shadow-sm border-0 rounded-2">
    <div class="card-body p-3">
        <form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold text-dark-green fs-6">Title</label>
                        <input type="text" class="form-control form-control-sm @error('title') is-invalid @enderror"
                            id="title" name="title" value="{{ old('title', $post->title) }}" required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label fw-bold text-dark-green fs-6">Content</label>
                        <textarea class="form-control form-control-sm @error('body') is-invalid @enderror"
                            id="body" name="body" rows="10" required>{{ old('body', $post->body) }}</textarea>
                        @error('body')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-bold text-dark-green fs-6">Category</label>
                        <select class="form-select form-select-sm @error('category_id') is-invalid @enderror"
                            id="category_id" name="category_id" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id', $post->category_id) == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label fw-bold text-dark-green fs-6">Featured Image</label>
                        @if($post->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid rounded" style="max-height: 100px;" alt="{{ $post->title }}">
                        </div>
                        @endif
                        <input type="file" class="form-control form-control-sm @error('image') is-invalid @enderror"
                            id="image" name="image" accept="image/*">
                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1 fs-6">Leave empty to keep current image</small>
                    </div>

                    <div class="mb-3">
                        <label for="published_at" class="form-label fw-bold text-dark-green fs-6">Publish Date</label>
                        <input type="datetime-local" class="form-control form-control-sm @error('published_at') is-invalid @enderror"
                            id="published_at" name="published_at" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}">
                        @error('published_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted d-block mt-1 fs-6">Leave empty to save as draft</small>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Cancel
                </a>
                <button type="submit" class="btn btn-primary-green btn-sm">
                    <i class="fas fa-save me-1"></i>Update Post
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
