@extends('frontend.layouts.app')

@section('title', __('frontend.articles.index_title'))

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    {{-- Search + Tag --}}
    <form method="GET" action="{{ route('articles.index') }}" class="d-flex" style="gap: 0.5rem;">
        <input type="text"
               name="q"
               value="{{ $search ?? '' }}"
               class="form-control form-control-sm"
               placeholder="{{ __('frontend.articles.search_all_placeholder') }}">

        <select class="form-select form-select-sm" name="tag" onchange="this.form.submit()">
            <option value="">{{ __('frontend.tags.all') }}</option>
            @foreach ($tags as $tagItem)
                <option value="{{ $tagItem->name }}" @selected(($tag ?? '') == $tagItem->name)>
                    #{{ $tagItem->name }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-sm btn-success">
            {{ __('frontend.common.search') ?? 'بحث' }}
        </button>
    </form>

    {{-- Upload Excel --}}
    <form action="{{ route('uploadExcel') }}" method="POST" enctype="multipart/form-data" class="d-flex" style="gap: 0.25rem;">
        @csrf
        <input type="file" name="up" class="btn btn-sm text-white" style="background:#00C292;">
        <button type="submit" class="btn btn-sm text-white" style="background:#00C292;">
            {{ __('frontend.excel.send') }}
        </button>
    </form>

    {{-- Export --}}
    @can('download excel')
        <a href="{{ route('export') }}" class="btn btn-sm text-white" style="background:#00C292;">
            {{ __('frontend.excel.download') }}
        </a>
    @endcan
</div>

{{-- Articles --}}
@if ($articles->isEmpty())
    <p class="text-muted">{{ __('frontend.articles.no_articles') }}</p>
@else
    <div class="row">
        @foreach ($articles as $article)
            <div class="col-md-4 mb-4">
                <div class="article-card p-3 d-flex flex-column justify-content-between h-100"
                     x-data="{ showComments: false }">

                    <div>
                        <div class="article-thumb-wrapper mb-2">
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" width="100%">
                        </div>

                        <h5>{{ $article->title }}</h5>
                        <p class="text-muted mb-2">
                            {{ \Illuminate\Support\Str::limit($article->short_description ?? $article->content, 80) }}
                        </p>
                    </div>

                    <div class="mt-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm text-white" style="background:#00C292;">
                                {{ __('frontend.articles.btn_read_more') }}
                            </a>

                            <small class="text-muted">
                                {{ $article->created_at->format('Y-m-d') }}
                            </small>
                        </div>

                        {{-- Tags --}}
                        @if ($article->tags->isNotEmpty())
                            <div class="mt-2">
                                @foreach ($article->tags as $t)
                                    <span class="badge bg-secondary">#{{ $t->name }}</span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Actions --}}
                        <div class="d-flex justify-content-between align-items-center mt-2">

                            <div class="mb-3" style="gap: 0.5rem;">
                                @include('frontend.articles.rating-stars')
                            </div>
                            {{-- Comments toggle --}}
                            <button type="button"
                                    class="btn btn-sm btn-link text-decoration-none p-0"
                                    @click="showComments = !showComments">
                                💬 {{ $article->comments_count }}
                            </button>

                        </div>

                        {{-- Comments list --}}
                        <div x-show="showComments" x-transition class="mt-3 border-top pt-2">
                            @if ($article->comments->isEmpty())
                                <p class="text-muted small mb-0">لا توجد تعليقات</p>
                            @else
                                @foreach ($article->comments as $comment)
                                    <div class="mb-2">
                                        <strong>{{ $comment->user->name ?? 'مستخدم' }}:</strong>
                                        <span class="text-muted">{{ $comment->body }}</span>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $articles->links() }}
    </div>
@endif

@endsection
