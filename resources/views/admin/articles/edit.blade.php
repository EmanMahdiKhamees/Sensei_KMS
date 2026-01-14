@extends('admin.layouts.admin')

@section('title', __('admin.Edit Article'))

@section('content')
    {{-- مسافة بسيطة من أعلى الصفحة --}}
    <div style="margin-top: 50px;"></div>

    <div class="card">
        <div class="card-body">
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 style="font-weight:600; margin:10px;">{{ __('admin.Edit Article') }}</h4>
                    <small class="text-muted">{{ $article->created_at->format('Y-m-d') }} —
                        {{ $article->author->name ?? '-' }}</small>
                </div>

                <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-info" style="padding:6px 12px;">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <a href="{{ route('admin.articles.show', $article->id) }}" class="btn btn-sm btn-warning"
                        style="padding:6px 12px;">
                        <i class="notika-icon notika-eye"></i> {{ __('admin.View') }}
                    </a>

                    <button type="submit" form="article-edit-form" class="btn btn-sm btn-primary"
                        style="padding:6px 12px;">
                        <i class="notika-icon notika-disk"></i> {{ __('admin.Save changes') }}
                    </button>

                    <form method="POST" action="{{ route('admin.articles.destroy', $article->id) }}"
                        onsubmit="return confirm('{{ __('admin.Move to trash?') }}');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" style="padding:6px 12px;">
                            <i class="notika-icon notika-trash"></i> {{ __('admin.Trash') }}
                        </button>
                    </form>
                </div>
            </div>

            <hr>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form id="article-edit-form" action="{{ route('admin.articles.update', $article->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- ✔️ تعديل مهم: إضافة مسافة متساوية بين الحقول --}}
                <div class="row custom-card">

                    <div class="col-md-6" style="margin-bottom: 20px">
                        <label class="form-label">{{ __('admin.Title') }}</label>
                        <input type="text" name="title" value="{{ old('title', $article->title) }}"
                            class="form-control @error('title') is-invalid @enderror">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6" style="margin-bottom: 20px">
                        <label class="form-label">{{ __('admin.Short description') }}</label>
                        <textarea name="short_description" rows="3" class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $article->short_description) }}</textarea>
                        @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12" style="margin-bottom: 20px">
                        <label class="form-label">{{ __('admin.Content') }}</label>
                        <textarea name="content" rows="6" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6" style="margin-bottom: 20px">
                        <label class="form-label">{{ __('admin.Category') }}</label>
                        <select name="category_id" class="form-control @error('category_id') is-invalid @enderror">
                            <option value="">{{ __('admin.-- Select category --') }}</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $article->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tags --}}
                    <div class="col-md-6" style="margin-bottom:20px">
                        <label class="form-label">{{ __('admin.Tags') }}</label>
                        <select name="tags[]" class="form-control" multiple>
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', $article->tags->pluck('id')->toArray())) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- New Tag --}}
                    <div class="col-md-6" style="margin-bottom:20px">
                        <label class="form-label">{{ __('admin.Add new tag') }}</label>
                        <input type="text" name="new_tag" class="form-control" placeholder="Laravel">
                    </div>

                    <div class="col-md-6" style="margin-bottom: 20px">
                        <label class="form-label">{{ __('admin.Status') }}</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>
                                {{ __('admin.Draft') }}</option>
                            <option value="pending" {{ old('status', $article->status) == 'pending' ? 'selected' : '' }}>
                                {{ __('admin.Pending') }}</option>
                            <option value="published"
                                {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>
                                {{ __('admin.Published') }}</option>
                            <option value="rejected" {{ old('status', $article->status) == 'rejected' ? 'selected' : '' }}>
                                {{ __('admin.Rejected') }}</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12" style="margin-bottom: 20px">
                        <label class="form-label">{{ __('admin.Attachment (optional)') }}</label>

                        @if ($article->attachment_path)
                            <div class="mb-5">
                                @php
                                    $isImage = preg_match('/\.(png|jpe?g|gif|webp)$/i', $article->attachment_path);
                                @endphp

                                @if ($isImage)
                                    <img src="{{ asset('storage/' . $article->attachment_path) }}" alt="attachment"
                                        class="rounded" style="max-height:120px;">
                                @else
                                    <a href="{{ asset('storage/' . $article->attachment_path) }}" target="_blank">
                                        {{ __('admin.Current file') }}
                                    </a>
                                @endif
                            </div>
                        @endif

                        <input type="file" name="attachment"
                            class="form-control @error('attachment') is-invalid @enderror">
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </form>
        </div>
    </div>

    {{-- مسافة إضافية كبيرة أسفل الصفحة --}}
    <div style="height:100px;"></div>
@endsection
