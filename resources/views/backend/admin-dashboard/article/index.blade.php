@extends('layout.main')

@section('content')
<div class="container mt-4">
    <h2>Articles</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.article.create') }}" class="btn btn-primary mb-3">Add New Article</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Description</th>
                <th>Author</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($articles as $article)
            <tr>
                <td>{{ $article->id }}</td>
                <td>{{ $article->title }}</td>
                <td>{{ Str::limit($article->content, 50) }}</td>
                <td>{{ Str::limit($article->description, 50) }}</td>
                <td>{{ $article->author->name ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('admin.article.edit', $article->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.article.destroy', $article->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No articles found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection