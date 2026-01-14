@extends('admin.layouts.admin')

@section('title', __('admin.Edit Category'))

@section('content')
    {{-- مسافة من أعلى الصفحة --}}
    <div style="margin-top: 50px;"></div>

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 style="font-weight:600; margin:10px;">
                        {{ __('admin.Edit Category') }}
                    </h4>
                    <small class="text-muted">
                        {{ $category->created_at->format('Y-m-d') }}
                    </small>
                </div>

                <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-info" style="padding:6px 12px;">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <button type="submit" form="category-edit-form" class="btn btn-sm btn-primary"
                        style="padding:6px 12px;">
                        <i class="notika-icon notika-disk"></i> {{ __('admin.Save changes') }}
                    </button>

                    <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}"
                        onsubmit="return confirm('{{ __('admin.Delete this category?') }}');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" style="padding:6px 12px;">
                            <i class="notika-icon notika-trash"></i> {{ __('admin.Delete') }}
                        </button>
                    </form>
                </div>
            </div>

            <hr>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Form --}}
            <form id="category-edit-form" action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row custom-card">

                    {{-- Name --}}
                    <div class="col-md-6" style="margin-bottom:20px;">
                        <label class="form-label">{{ __('admin.Name') }}</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}"
                            class="form-control @error('name') is-invalid @enderror">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-md-6" style="margin-bottom:20px;">
                        <label class="form-label">{{ __('admin.Description') }}</label>
                        <textarea name="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- مسافة أسفل الصفحة --}}
    <div style="height:100px;"></div>
@endsection
