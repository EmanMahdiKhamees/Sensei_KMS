@extends('frontend.layouts.app')

@section('title', __('frontend.categories.create_title'))

@section('content')
    <h3 class="mb-4">{{ __('frontend.categories.create_heading') }}</h3>

    <form action="{{ route('categories.store') }}" method="POST" class="card p-4">
        @csrf

        <div class="mb-3">
            <label class="form-label">{{ __('frontend.categories.field_name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('frontend.categories.field_description') }}</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn text-white" style="background:#00C292;">
            {{ __('frontend.categories.btn_save') }}
        </button>
    </form>
@endsection
