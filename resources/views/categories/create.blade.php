@extends('layouts.app')

@section('content')

    <h3>Create Category</h3>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data" id="categoryForm">
        @csrf

        <div class="mb-3">
            <label>Category Name *</label>
            <input type="text"
                name="name"
                id="name"
                class="form-control"
                value="{{ old('name') }}"
                maxlength="50"
                required>
            <small id="nameError" style="color:red;"></small>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                    id="description"
                    class="form-control"
                    rows="4"
                    maxlength="1000">{{ old('description') }}</textarea>
            <small id="descriptionError" style="color:red;"></small>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file"
                name="image"
                id="image"
                class="form-control"
                accept="image/png, image/jpeg">
            <small id="imageError" style="color:red;"></small>
        </div>

        <button type="submit" class="btn btn-primary">
            Save
        </button>

        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>
@endsection

@push('scripts')
    <script>
        document.getElementById('categoryForm').addEventListener('submit', function(e) {

            let valid = true;

            document.getElementById('nameError').innerText = "";
            document.getElementById('imageError').innerText = "";

            let name = document.getElementById('name').value.trim();
            let image = document.getElementById('image').files[0];
            console.log('name',name);

            if (name === "") {
                document.getElementById('nameError').innerText = "Category name is required.";
                valid = false;
            }

            if (name.length < 3) {
                document.getElementById('nameError').innerText = "Category name must be contain minimun 3 characters.";
                valid = false;
            }

            if (name.length > 50) {
                document.getElementById('nameError').innerText = "Category name must not exceed 50 characters.";
                valid = false;
            }

            if (image) {
                let allowedTypes = ['image/jpeg', 'image/png'];
                if (!allowedTypes.includes(image.type)) {
                    document.getElementById('imageError').innerText = "Only JPG and PNG images are allowed.";
                    valid = false;
                }

                if (image.size > 2 * 1024 * 1024) {
                    document.getElementById('imageError').innerText = "Image size must be less than 2MB.";
                    valid = false;
                }
            }
            console.log('valid-',valid);
            if (!valid) {
                e.preventDefault();
            }
        });
    </script>
@endpush
