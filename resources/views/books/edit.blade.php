@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Book</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('books.update', $book->id) }}"
      method="POST"
      enctype="multipart/form-data"
      novalidate>

    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="form-label">Book Name *</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $book->name) }}"
                   required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Short Description</label>
            <input type="text"
                   name="description_short"
                   class="form-control"
                   value="{{ old('description_short', $book->description_short) }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Author Name *</label>
            <input type="text"
                   name="author_name"
                   class="form-control"
                   value="{{ old('author_name', $book->author_name) }}"
                   required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Full Description *</label>
            <textarea name="description"
                      class="form-control"
                      rows="4"
                      required>{{ old('description', $book->description) }}</textarea>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Publisher Name</label>
            <input type="text"
                   name="publisher_name"
                   class="form-control"
                   value="{{ old('publisher_name', $book->publisher_name) }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Pages Count</label>
            <input type="number"
                   name="pages_count"
                   class="form-control"
                   value="{{ old('pages_count', $book->pages_count) }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Publish Date</label>
            <input type="date"
                   name="publish_date"
                   class="form-control"
                   value="{{ old('publish_date', $book->publish_date) }}">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Category *</label>
            <select name="category_id" class="form-select">
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ old('category_id', $book->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Language *</label>
            <select name="language_id" class="form-select">
                <option value="">Select Language</option>
                @foreach($languages as $lang)
                    <option value="{{ $lang->id }}"
                        {{ old('language_id', $book->language_id) == $lang->id ? 'selected' : '' }}>
                        {{ $lang->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Thumbnail</label><br>
            @if($book->thumbnail)
                <img src="{{ asset('storage/'.$book->thumbnail) }}"
                     width="100"
                     class="mb-2">
            @endif
            <input type="file" name="thumbnail" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">PDF</label>
            <input type="file" name="pdf" class="form-control">
        </div>

    </div>

    <button type="submit" class="btn btn-primary">Update Book</button>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>

</form>

@endsection
