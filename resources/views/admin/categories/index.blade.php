@extends('layouts.admin')

@section('title', 'Categories Management')
@section('page-title', 'Categories')

@section('page-actions')
<a href="{{ route('admin.categories.create') }}" class="btn btn-primary-green btn-sm">
    <i class="fas fa-plus me-1"></i>Create New Category
</a>
@endsection

@section('content')
<div class="card shadow-sm border-0 rounded-2">
    <div class="card-body p-2">
        @if($categories->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Posts</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td class="fw-bold text-dark-green">{{ $category->name }}</td>
                        <td><code class="fs-6">{{ $category->slug }}</code></td>
                        <td>
                            <span class="badge bg-primary-green">{{ $category->posts_count }}</span>
                        </td>
                        <td class="fs-6">{{ $category->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-green btn-sm py-0">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @if($category->posts_count == 0)
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm py-0"
                                        onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-2">
            {{ $categories->links() }}
        </div>
        @else
        <div class="text-center py-4">
            <i class="fas fa-tags fa-2x text-muted mb-2"></i>
            <h6 class="text-dark-green">No categories yet</h6>
            <p class="text-muted fs-6">Get started by creating your first category.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-green btn-sm">
                <i class="fas fa-plus me-1"></i>Create Category
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
