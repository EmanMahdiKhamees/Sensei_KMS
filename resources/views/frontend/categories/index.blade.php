@extends('frontend.layouts.app')

@section('title', __('frontend.categories.index_title'))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">{{ __('frontend.categories.index_heading') }}</h3>

        <div class="d-flex" style="gap: 0.5rem;">
            <form method="GET" action="{{ route('categories.index') }}" class="d-flex" style="gap: 0.5rem;">
                <input type="text" name="q" class="form-control form-control-sm"
                    placeholder="{{ __('frontend.categories.search_placeholder') }}" value="{{ request('q') }}">
                <button class="btn btn-sm text-white" style="background:#00C292;">
                    {{ __('frontend.categories.btn_search') }}
                </button>
            </form>

            {{-- @hasanyrole('admin|manager')
                <a href="{{ route('categories.create') }}" class="btn btn-sm text-white" style="background:#00C292;">
                    {{ __('frontend.categories.btn_new') }}
                </a>
            @endhasanyrole --}}

            @can('manage categories')
                <a href="{{ route('categories.create') }}" class="btn btn-sm text-white" style="background:#00C292;">
                    {{ __('frontend.categories.btn_new') }}
                </a>
            @endcan

        </div>
    </div>

    @if (request('q'))
        <p class="text-muted">
            {{ __('frontend.categories.search_results_for') }}
            <strong>{{ request('q') }}</strong>
        </p>
    @endif

    @if ($categories->isEmpty())
        <p class="text-muted">{{ __('frontend.categories.no_categories') }}</p>
    @else
        <div class="row">
            @foreach ($categories as $category)
                @php
                    // عدد المقالات في التصنيف (بدون ما نعتمد على withCount)
                    $articlesCount = $category->articles_count ?? $category->articles()->count();
                @endphp

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-3 category-card">
                        <div class="card-body d-flex flex-column">

                            {{-- العنوان + الأيقونة --}}
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2 rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:32px;height:32px;background:#00C2921a;">
                                    <span style="font-size: 18px;">📁</span>
                                </div>

                                <h5 class="mb-0 text-truncate">
                                    {{ $category->name }}
                                </h5>
                            </div>

                            {{-- الوصف --}}
                            <p class="text-muted small mt-2 mb-3" style="min-height: 48px;">
                                {{ \Illuminate\Support\Str::limit($category->description, 90) }}
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                {{-- عدد المقالات --}}
                                <span class="badge bg-light text-muted">
                                    {{ $articlesCount }} {{ __('frontend.categories.badge_articles') }}
                                </span>

                                {{-- زر العرض --}}
                                <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm text-white px-3"
                                    style="background:#00C292;border-radius:999px;">
                                    {{ __('frontend.categories.btn_view') }}
                                </a>

                                @auth
                                    @php
                                        $subscribed = auth()->user()->subscribedCategories->contains($category->id);
                                    @endphp

                                    <form method="POST" action="{{ route('categories.subscribe', $category->id) }}">
                                        @csrf

                                        <button
                                            class="btn btn-sm {{ $subscribed ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            {{ $subscribed ? __('frontend.categories.unsubscribe') : __('frontend.categories.subscribe') }}
                                        </button>
                                    </form>
                                @endauth

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
