@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Languages</h2>
    <a href="{{ route('languages.create') }}" class="btn btn-primary">
        + Add Language
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">

        <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Code</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($languages as $language)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $language->name ?? '' }}</td>

                        <td>{{ $language->code ?? ''}}</td>

                        <td>
                            <a href="{{ route('languages.edit',$language->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('languages.destroy',$language->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this language?')">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-4">
                            No Languages found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
