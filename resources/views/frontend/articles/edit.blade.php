@extends('frontend.layouts.app')

@section('title', __('frontend.articles.edit_title'))

@section('content')
    <h3 class="mb-4">{{ __('frontend.articles.edit_heading') }}</h3>

    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="card p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_title') }}</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}"
                class="form-control @error('title') is-invalid @enderror">
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_short_description') }}</label>
            <input type="text" name="short_description"
                value="{{ old('short_description', $article->short_description) }}"
                class="form-control @error('short_description') is-invalid @enderror">
            @error('short_description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_content') }}</label>
            <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <hr>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_category') }}</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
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
                    <option value="{{ $tag->id }}"
                        {{ in_array($tag->id, old('tags', $article->tags->pluck('id')->toArray())) ? 'selected' : '' }}>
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

        {{-- Current attachment --}}
        @if ($article->attachment_path)
            <div class="mb-3">
                <p class="mb-1">{{ __('frontend.articles.current_attachment') }}</p>
                <a href="{{ asset('storage/' . $article->attachment_path) }}" target="_blank">
                    {{ __('frontend.articles.btn_view_attachment') }}
                </a>
            </div>
        @endif

        {{-- New attachment --}}
        <div class="mb-3">
            <label class="form-label">{{ __('frontend.articles.field_new_attachment') }}</label>
            <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror">
            @error('attachment')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex" style="gap: 0.5rem;">
            @if ($article->status === 'draft')
                <button name="action" value="draft" class="btn btn-secondary">
                    {{ __('frontend.articles.btn_save_draft') }}
                </button>

                <button name="action" value="submit" class="btn text-white" style="background:#00C292;">
                    {{ __('frontend.articles.btn_save_submit') }}
                </button>
            @elseif($article->status === 'pending')
                <button name="action" value="submit" class="btn text-white" style="background:#00C292;">
                    {{ __('frontend.articles.btn_save_changes') }}
                </button>
            @endif
        </div>

    </form>
@endsection
