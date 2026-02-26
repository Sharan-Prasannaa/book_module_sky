@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Category</h2>

<form action="{{ route('categories.update',$category->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation"
      novalidate>
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Category Name *</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name',$category->name) }}"
               required maxlength="50">

        @error('name')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description"
                  class="form-control @error('description') is-invalid @enderror"
                  rows="4"
                  maxlength="1000">{{ old('description',$category->description) }}</textarea>

        @error('description')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Image</label>

        @if($category->image)
            <div class="mb-2">
                <img src="{{ asset('storage/'.$category->image) }}"
                     width="120">
            </div>
        @endif

        <input type="file"
               name="image"
               class="form-control @error('image') is-invalid @enderror"
               accept="image/*"
               onchange="previewImage(event)">

        @error('image')
            <div class="error-text">{{ $message }}</div>
        @enderror

        <img id="preview" class="mt-2" width="120" style="display:none;">
    </div>

    <button type="submit" class="btn btn-success">
        Update
    </button>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        Cancel
    </a>

</form>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection
