@extends('layouts.main')

@section('title', $book->title)

@section('content')
<div class="container my-5">
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary mb-4">
        <i class="fas fa-arrow-left me-1"></i> Back to Marketplace
    </a>

    <div class="card shadow-sm border-0 p-4">
        <div class="row g-4">
            <div class="col-md-5 text-center">
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" class="img-fluid rounded shadow-sm" alt="{{ $book->title }}" style="max-height: 450px; object-fit: cover;">
                @else
                    <div class="bg-light text-center py-5 rounded" style="height: 400px;">
                        <i class="fas fa-book fa-5x text-secondary mt-5"></i>
                        <p class="text-muted mt-2">No Image Available</p>
                    </div>
                @endif
            </div>

            <div class="col-md-7 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge bg-secondary mb-2">{{ $book->category->name }}</span>
                    <h1 class="fw-bold text-dark mb-1">{{ $book->title }}</h1>
                    <p class="text-muted fs-5 mb-3">By: {{ $book->author }}</p>
                    
                    <h3 class="text-success fw-bold mb-4">
                        {{ $book->price > 0 ? '$' . number_format($book->price, 2) : 'Free' }}
                    </h3>

                    <h5 class="fw-bold">Description:</h5>
                    <p class="text-secondary fs-6 mb-4" style="white-space: pre-line;">
                        {{ $book->description }}
                    </p>
                </div>

                <div class="card bg-light border-0 p-3 mt-3">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-address-card me-2"></i>Seller Information</h5>
                    <p class="mb-2"><strong>Name:</strong> {{ $book->user->name }}</p>
                    <p class="mb-0"><strong>Phone/WhatsApp:</strong> 
                        @if($book->user->phone)
                            <a href="https://wa.me/{{ $book->user->phone }}" target="_blank" class="btn btn-sm btn-success ms-2">
                                <i class="fab fa-whatsapp me-1"></i> Contact Seller
                            </a>
                        @else
                            <span class="text-muted">No phone number provided</span>
                        @endif
                    </p>
                </div>
                @auth
    @if(auth()->id() == $book->user_id && !$book->is_sold)
        <div class="mt-4 border-top pt-3 d-flex gap-2">
            <form action="{{ route('books.sold', $book->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check-circle me-1"></i> Mark as Sold
                </button>
            </form>
            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Edit Book
            </a>

            <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-1"></i> Delete Book
                </button>
            </form>
        </div>
    @endif
@endauth
            </div>
        </div>
    </div>
</div>
@endsection