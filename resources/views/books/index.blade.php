@extends('layouts.main')

@section('title', 'Used Books Marketplace')

@section('content')
<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold text-dark">Available Books</h1>
            <p class="text-muted">Find your next favorite book at a great price!</p>
        </div>

<div class="card shadow-sm border-0 p-3 mb-4">
    <form action="{{ route('books.index') }}" method="GET" class="row g-2">
        <div class="col-md-8">
            <input type="text" name="search" class="form-control" placeholder="Search by book title or author..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="fas fa-search me-1"></i> Search
            </button>
            @if(request('search'))
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </form>
</div>




        @auth
            <a href="{{ route('books.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="fas fa-plus me-1"></i> Sell Your Book
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                Login to Sell
            </a>
        @endauth
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($books as $book)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 250px; object-fit: cover;">
                    @else
                        <div class="bg-light text-center py-5" style="height: 250px;">
                            <i class="fas fa-book fa-4x text-secondary mt-4"></i>
                            <p class="text-muted mt-2">No Image Available</p>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-secondary mb-2 align-self-start">{{ $book->category->name }}</span>
                        
                        <h4 class="card-title fw-bold text-dark mb-1">{{ $book->title }}</h4>
                        <p class="text-muted mb-2">By: {{ $book->author }}</p>

                        <h5 class="text-success fw-bold mb-3">
                            {{ $book->price > 0 ? '$' . number_format($book->price, 2) : 'Free' }}
                        </h5>

                        <hr class="mt-auto">

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i> {{ $book->user->name }}
                            </small>
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-dark px-3">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4 class="text-muted">No books available for sale right now.</h4>
            </div>
        @endforelse
        <div class="d-flex justify-content-center mt-5">
    {{ $books->links('pagination::bootstrap-5') }}
       </div>
    </div>

</div>
@endsection