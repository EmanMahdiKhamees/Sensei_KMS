@extends('frontend.layouts.app')

@section('title', $category->name)

@section('content')
    @php
        $articlesCount = $articles->count();
    @endphp

    {{-- Category header card --}}
    <div class="card border-0 shadow-sm mb-4 rounded-3">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center">
            {{-- Icon --}}
            <div class="me-md-3 mb-3 mb-md-0 d-flex align-items-center justify-content-center"
                style="width:56px;height:56px;border-radius:50%;background:#00C2921a;">
                <span style="font-size:26px;">📁</span>
            </div>

            <div class="flex-grow-1">
                <h3 class="mb-1">{{ $category->name }}</h3>

                <p class="text-muted mb-2" style="max-width: 700px;">
                    {{ $category->description }}
                </p>

                <div class="mt-auto d-flex justify-content-between align-items-center">
                    {{-- عدد المقالات --}}
                    <span class="badge bg-light text-muted">
                        {{ $articlesCount }} {{ __('frontend.categories.badge_articles') }}
                    </span>

                    {{-- أزرار العرض / تعديل / حذف --}}
                    <div class="btn-group" role="group" aria-label="Category actions">
                        {{-- View (green) --}}
                        <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm text-white px-3"
                            style="background:#00C292;border-radius:999px;">
                            {{ __('frontend.categories.btn_view') }}
                        </a>

                        {{-- Edit (blue) --}}
                        @hasanyrole('admin|manager')
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm text-white px-3"
                                style="background:#0d6efd;border-radius:999px;">
                                {{ __('frontend.categories.btn_edit') }}
                            </a>
                        @endhasanyrole

                        {{-- Delete (red) --}}
                        @role('admin')
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('{{ __('frontend.categories.confirm_delete') ?? 'Are you sure?' }}');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm text-white px-3" style="background:#dc3545;border-radius:999px;">
                                    {{ __('frontend.categories.btn_delete') }}
                                </button>
                            </form>
                        @endrole
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Articles list --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">{{ __('frontend.categories.show_articles_heading') }}</h5>
    </div>

    @if ($articles->isEmpty())
        <div class="alert alert-light border text-muted">
            {{ __('frontend.categories.no_articles_in_category') }}
        </div>
    @else
        <div class="row">
            @foreach ($articles as $article)
                @php
                    $isImage =
                        $article->attachment_path &&
                        preg_match('/\.(png|jpe?g|gif|webp)$/i', $article->attachment_path);

                    $commentsCount = $article->comments_count ?? $article->comments->count();
                @endphp

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm rounded-3 article-card">
                        {{-- Thumbnail --}}
                        <div class="ratio ratio-16x9">
                            <img src="{{ $isImage ? asset('storage/' . $article->attachment_path) : asset('frontend/assets/images/default_article.jpg') }}"
                                alt="{{ $article->title }}" class="card-img-top"
                                style="object-fit: cover; border-top-left-radius: .7rem; border-top-right-radius: .7rem;">
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2 text-truncate">
                                {{ $article->title }}
                            </h5>

                            <p class="card-text text-muted small mb-2" style="min-height: 48px;">
                                {{ \Illuminate\Support\Str::limit($article->short_description ?? $article->content, 90) }}
                            </p>

                            {{-- Rating stars --}}
                            <div class="mt-1">
                                @include('frontend.articles.rating-stars')
                            </div>

                            {{-- Footer: button + date + comments count --}}
                            <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                                <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm text-white px-3"
                                    style="background:#00C292;border-radius:999px;">
                                    {{ __('frontend.articles.btn_read_more') }}
                                </a>

                                <div class="text-end">
                                    <small class="d-block text-muted">
                                        {{ $article->created_at->format('Y-m-d') }}
                                    </small>
                                    <small class="text-muted">
                                        💬
                                        {{ trans_choice('frontend.comments.counter.label', $commentsCount, ['count' => $commentsCount]) }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            {{ __('frontend.categories.btn_back_to_categories') }}
        </a>
    </div>
@endsection
