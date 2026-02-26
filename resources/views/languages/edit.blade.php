@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Language</h2>

<form action="{{ route('languages.update',$language->id) }}" method="POST" class="needs-validation" novalidate>
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Language Name *</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name',$language->name) }}"
               required maxlength="50">

        @error('name')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Language Code</label>
        <textarea name="code"
                  class="form-control @error('code') is-invalid @enderror"
                  rows="4"
                  maxlength="1000">{{ old('code',$language->code) }}</textarea>

        @error('code')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success">
        Update
    </button>

    <a href="{{ route('languages.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>
@endsection
