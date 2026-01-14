@extends('admin.layouts.admin')

@section('title', __('admin.Create Category'))

@section('content')

    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 style="font-weight:600; margin:0;">{{ __('admin.Create Category') }}</h4>
                    <small class="text-muted">{{ __('admin.Add a new category') }}</small>
                </div>

                <div style="display:flex; gap:8px; align-items:center;">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-info" style="padding:6px 12px;">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <button type="submit" form="category-create-form" class="btn btn-sm btn-success"
                        style="padding:6px 12px;">
                        <i class="notika-icon notika-plus"></i> {{ __('admin.Create') }}
                    </button>
                </div>
            </div>

            <hr>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Form --}}
            <form id="category-create-form" action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <div class="row" style="display:flex; flex-wrap:wrap; gap:20px;">

                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.Name') }}</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-12">
                        <label class="form-label">{{ __('admin.Description') }}</label>
                        <textarea name="description" rows="3"
                            class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </form>

        </div>
    </div>

    <div style="height:100px;"></div>

@endsection
