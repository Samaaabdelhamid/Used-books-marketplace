@extends('layouts.main')

@section('title', 'Edit Book')

@section('content')
<div class="container my-5" style="max-width: 700px;">
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary mb-4">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-warning text-dark py-3">
            <h4 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i> Edit Book Details</h4>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">Book Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Author</label>
                    <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $book->price) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" rows="4" class="form-control" required>{{ old('description', $book->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Change Book Cover (Optional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm">
                    <i class="fas fa-save me-1"></i> Update Book
                </button>
            </form>
        </div>
    </div>
</div>
@endsection