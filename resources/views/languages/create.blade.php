@extends('layouts.app')

@section('content')

    <h3>Create Language</h3>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('languages.store') }}" method="POST" id="language_form">
        @csrf

        <div class="mb-3">
            <label>Language Name *</label>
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
            <label>Language Code *</label>
            <textarea name="code"
                    id="code"
                    class="form-control"
                    rows="4" required>{{ old('code') }}</textarea>
            <small id="codeError" style="color:red;"></small>
        </div>

        <button type="submit" class="btn btn-primary">
            Save
        </button>

        <a href="{{ route('languages.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>
@endsection

@push('scripts')
    <script>
        document.getElementById('language_form').addEventListener('submit', function(e) {
            console.log('language');

            let valid = true;

            document.getElementById('nameError').innerText = "";
            document.getElementById('codeError').innerText = "";

            let name = document.getElementById('name').value.trim();
            let code = document.getElementById('code').value.trim();
            console.log('name-',name);
            console.log('valid-',valid);

            if (name === "") {
                document.getElementById('nameError').innerText = "Language name is required.";
                valid = false;
            }

            if (name.length < 3) {
                document.getElementById('nameError').innerText = "Language name must be contain minimun 3 characters.";
                valid = false;
            }

            if (name.length > 100) {
                document.getElementById('nameError').innerText = "Language name must not exceed 100 characters.";
                valid = false;
            }
            console.log('valid-',valid);
            if (!valid) {
                e.preventDefault();
            }
        });
    </script>
@endpush
