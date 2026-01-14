@extends('admin.layouts.admin')

@section('title', __('admin.Create Article'))

@section('content')
    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 style="font-weight:600; margin:10px;">
                        {{ __('admin.Create Article') }}
                    </h4>
                    <small class="text-muted">{{ __('admin.Add new article') }}</small>
                </div>

                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-info">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <button type="submit" form="article-create-form" class="btn btn-sm btn-success">
                        <i class="notika-icon notika-plus"></i> {{ __('admin.Create') }}
                    </button>
                </div>
            </div>

            <hr>

            <form id="article-create-form" action="{{ route('admin.articles.store') }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="row custom-card">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('admin.Title') }}</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('admin.Short description') }}</label>
                        <textarea name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description') }}</textarea>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">{{ __('admin.Content') }}</label>
                        <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror">{{ old('content') }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('admin.Category') }}</label>
                        <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">{{ __('admin.-- Select category --') }}</option>

                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    {{-- Tags --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('admin.Tags') }}</label>
                        <select name="tags[]" class="form-control" multiple>
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ collect(old('tags'))->contains($tag->id) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- New Tag --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('admin.Add new tag') }}</label>
                        <input type="text" name="new_tag" class="form-control" placeholder="Laravel">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('admin.Status') }}</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                                {{ __('admin.Published') }}</option>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                                {{ __('admin.Draft') }}
                            </option>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>
                                {{ __('admin.Pending') }}
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">{{ __('admin.Attachment') }}</label>
                        <input type="file" name="attachment" class="form-control">
                    </div>

                </div>
            </form>

        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
