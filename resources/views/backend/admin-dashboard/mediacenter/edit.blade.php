@extends('backend.layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Mediacenter Entry</h2>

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

    <form action="{{ route('admin.mediacenter.update', $mediacenter->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input 
                type="text" 
                class="form-control" 
                id="title" 
                name="title" 
                value="{{ old('title', $mediacenter->title) }}" 
                required
            >
        </div>

        {{-- Slug --}}
        <div class="mb-3">
            <label for="slug" class="form-label">Slug</label>
            <input 
                type="text" 
                class="form-control" 
                id="slug" 
                name="slug" 
                value="{{ old('slug', $mediacenter->slug) }}" 
                required
            >
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea 
                class="form-control" 
                id="description" 
                name="description" 
                rows="4"
            >{{ old('description', $mediacenter->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Entry</button>
    </form>
</div>
@endsection