@extends('layouts.app')

@section('content')

<h2 class="mb-4">Books</h2>

<a href="{{ route('books.create') }}" class="btn btn-primary mb-3">
    Add New Book
</a>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ request('category') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <select name="language" class="form-select">
            <option value="">All Languages</option>
            @foreach($languages as $lang)
                <option value="{{ $lang->id }}"
                    {{ request('language') == $lang->id ? 'selected' : '' }}>
                    {{ $lang->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <button type="submit" class="btn btn-secondary">
            Filter
        </button>
        <a href="{{ route('books.index') }}" class="btn btn-outline-dark">
            Clear
        </a>
    </div>
</form>

@if($books->count())
    <div class="row">
        @foreach($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($book->thumbnail)
                        <img src="{{ asset('storage/'.$book->thumbnail) }}"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $book->name }}</h5>
                        <p class="card-text">{{ $book->description_short }}</p>
                        <p class="mb-1"><strong>Author:</strong> {{ $book->author_name }}</p>
                        <p class="mb-1"><strong>Published Date:</strong> {{ $book->publish_date }}</p>
                        <p class="mb-1"><strong>Category:</strong> {{ $book->category->name?? '' }}</p>
                        <p class="mb-1"><strong>Language:</strong> {{ $book->language->name ?? '' }}</p>
                        @if($book->pdf)
                            <a href="{{ asset('storage/'.$book->pdf) }}"
                            target="_blank"
                            class="btn btn-sm btn-outline-danger mt-2">
                                View PDF
                            </a>
                        @endif
                        <a href="{{ route('books.edit', $book->id) }}"
                           class="btn btn-sm btn-outline-primary mt-2">
                            Edit
                        </a>
                        <form action="{{ route('books.destroy',$book->id) }}"
                                method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this book?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- {{ $books->links() }} --}}
@else
    <p>No books found.</p>
@endif

@endsection
