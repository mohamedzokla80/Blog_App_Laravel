@extends('layouts.admin')

@section('title', 'Posts Management')
@section('page-title', 'Posts')

@section('page-actions')
<a href="{{ route('admin.posts.create') }}" class="btn btn-primary-green btn-sm">
    <i class="fas fa-plus me-1"></i>Create New Post
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm mb-3 border-0 rounded-2">
            <div class="card-body p-2">
                @if($posts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                            <tr class="align-middle">
                                <td>
                                    <a href="{{ route('admin.posts.show', $post) }}" class="text-dark-green fw-semibold text-decoration-none fs-6">
                                        {{ Str::limit($post->title, 40) }}
                                    </a>
                                </td>
                                <td>
                                    <span class="badge bg-primary-green fs-6">{{ Str::limit($post->category->name, 15) }}</span>
                                </td>
                                <td class="fs-6">{{ Str::limit($post->user->name, 15) }}</td>
                                <td class="fs-6">{{ $post->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.posts.show', $post) }}" class="btn btn-sm btn-outline-green py-0">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-green py-0">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0"
                                                onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-2">
                    {{ $posts->links() }}
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-file-alt fa-2x text-muted mb-2"></i>
                    <h6 class="text-dark-green">No posts yet</h6>
                    <p class="text-muted fs-6">Create your first post to get started.</p>
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary-green btn-sm">
                        <i class="fas fa-plus me-1"></i>Create Post
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
