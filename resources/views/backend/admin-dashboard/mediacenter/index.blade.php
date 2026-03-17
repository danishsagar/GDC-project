@extends('backend.layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Mediacenter Entries</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.mediacenter.create') }}" class="btn btn-primary mb-3">Add New Entry</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Slug</th>
                <th>Description</th>
                <th>Author</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mediacenters as $entry)
            <tr>
                <td>{{ $entry->id }}</td>
                <td>{{ $entry->title }}</td>
                <td>{{ $entry->slug }}</td>
                <td>{{ Str::limit($entry->description, 50) }}</td>
                <td>{{ $entry->author->name ?? 'N/A' }}</td>
                <td>
                    <a href="{{ route('admin.mediacenter.edit', $entry->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('admin.mediacenter.destroy', $entry->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>

                    <a href="{{ route('admin.mediacenter.show', $entry->id) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No entries found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection