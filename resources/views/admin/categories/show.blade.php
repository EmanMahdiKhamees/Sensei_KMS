@extends('admin.layouts.admin')

@section('title', __('admin.Category Details'))

@section('content')
    <div style="margin-top:50px;"></div>

    @php
        $name = $category->name;
        $description = $category->description;
    @endphp

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 style="font-weight:600; margin:0;">
                        {{ $name ?? __('admin.Untitled') }}
                    </h3>

                    <small class="text-muted">
                        {{ $category->created_at->format('Y-m-d') }}
                    </small>
                </div>

                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-info">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-warning">
                        <i class="notika-icon notika-edit"></i> {{ __('admin.Edit') }}
                    </a>
                </div>
            </div>
            <br>

            {{-- Category Details --}}
            <div class="custom-card">
                <h5>{{ __('admin.Category Details') }}</h5>

                <div class="mb-3">
                    <strong class="text-muted">{{ __('admin.Name') }}</strong>
                    <div class="mt-1">
                        {{ $name ?? '-' }}
                    </div>
                </div>
                <br>

                @if ($description)
                    <div>
                        <strong class="text-muted">{{ __('admin.Description') }}</strong>
                        <div class="mt-2">
                            {{ $description }}
                        </div>
                    </div>
                @endif
            </div>

            {{-- Latest Articles --}}
            <div class="custom-card">
                <h5>{{ __('admin.Latest Articles') }}</h5>

                @if ($category->articles && $category->articles->count())
                    <div class="row">
                        @foreach ($category->articles as $a)
                            @php
                                $title = $a->title;
                            @endphp

                            <div class="col-md-4">
                                <div class="custom-card" style="margin-bottom:15px;">
                                    <strong>
                                        {{ $title ?? __('admin.Untitled') }}
                                    </strong>

                                    <div class="text-muted" style="font-size:13px; margin:6px 0;">
                                        {{ $a->created_at->format('Y-m-d') }}
                                        — {{ $a->author->name ?? '-' }}
                                    </div>

                                    <div style="display:flex; gap:6px;">
                                        <a href="{{ route('admin.articles.show', $a->id) }}" class="btn btn-sm btn-info">
                                            <i class="notika-icon notika-eye"></i>
                                        </a>

                                        <a href="{{ route('admin.articles.edit', $a->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="notika-icon notika-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">{{ __('admin.No articles in this category yet.') }}</p>
                @endif
            </div>

            {{-- Footer --}}
            <p class="text-muted mt-3">
                <strong>{{ __('admin.Total articles') }}:</strong>
                {{ $category->articles_count ?? ($category->articles->count() ?? 0) }}
            </p>

        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
