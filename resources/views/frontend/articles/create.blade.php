@extends('frontend.layouts.app')

@section('title', __('frontend.articles.create_title'))

@section('content')
    <h3 class="mb-4">{{ __('frontend.articles.create_heading') }}</h3>


    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_title') }}</label>
            <input type="text" name="title" value="{{ old('title') }}"
                class="form-control @error('title') is-invalid @enderror">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Short description --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_short_description') }}</label>
            <input type="text" name="short_description" value="{{ old('short_description') }}"
                class="form-control @error('short_description') is-invalid @enderror">
            @error('short_description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Content --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_content') }}</label>
            <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror">{{ old('content') }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_category') }}</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">{{ __('frontend.articles.select_category') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tags --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.tags.label') }}</label>

            <select name="tags[]" class="form-select" multiple>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" {{ collect(old('tags'))->contains($tag->id) ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>

            <small class="text-muted">
                {{ __('frontend.tags.select_help') }}
            </small>
        </div>

        {{-- New Tag --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.tags.add_new') }}</label>
            <input type="text" name="new_tag" class="form-control" placeholder="{{ __('frontend.tags.placeholder') }}">
        </div>

        {{-- Attachment --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_attachment_opt') }}</label>
            <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
            @error('attachment')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button name="action" value="draft" class="btn btn-secondary">
                {{ __('frontend.articles.btn_save_draft') }}
            </button>
            <button name="action" value="submit" class="btn text-white" style="background:#00C292;">
                {{ __('frontend.articles.btn_save_submit') }}
            </button>
        </div>
    </form>

@section('scripts')
    <script>
        // Initialize TinyMCE
        tinymce.init({
            selector: 'textarea[name="content"]',
            plugins: 'link image table code help wordcount',
            toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | code'
        });
    </script>
@endsection

@endsection
