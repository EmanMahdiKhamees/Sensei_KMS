@extends('frontend.layouts.app')

@section('title', $article->title)

@section('content')
    @php
        $comments = $article->comments()->latest()->get();
        $commentsCount = $comments->count();

        $isImage = $article->attachment_path && preg_match('/\.(png|jpe?g|gif|webp)$/i', $article->attachment_path);
    @endphp

    <p class="text-muted mb-3">
        {{ __('frontend.articles.category_label') }}
        {{ $article->category->name ?? __('frontend.states.no_data') }} ·
        {{ $article->created_at->format('Y-m-d') }} ·
        <span class="badge bg-info">
            {{ __('frontend.articles.status_' . $article->status) }}
        </span>
    </p>

    <div class="mb-3" style="gap: 0.5rem;">
        @include('frontend.articles.rating-stars')
    </div>

    <div class="article-card p-4 mb-4">
        <h3 class="mb-2">{{ $article->title }}</h3>

        @if ($article->tags->isNotEmpty())
            <div class="mb-3">
                @foreach ($article->tags as $tag)
                    <span class="badge bg-info">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <div class="article-thumb-wrapper mb-3">
            <img src="{{ $isImage ? asset('storage/' . $article->attachment_path) : asset('frontend/assets/images/default_article.jpg') }}"
                alt="{{ $article->title }}" class="article-thumb" style="width:50% !important;">
        </div>

        <p class="text-muted mb-3">
            {{ __('frontend.articles.category_label') }}
            {{ $article->category->name ?? 'N/A' }} ·
            {{ $article->created_at->format('Y-m-d') }} ·
            <span class="badge bg-info">
                {{ __('frontend.articles.status_' . $article->status) }}
            </span>
        </p>

        <p>{{ $article->content }}</p>

        @if ($article->attachment_path && !$isImage)
            <div class="mt-3">
                <a href="{{ asset('storage/' . $article->attachment_path) }}" target="_blank"
                    class="btn btn-sm btn-outline-secondary">
                    {{ __('frontend.articles.btn_view_attachment') }}
                </a>
            </div>
        @endif

        <div class="mt-4 d-flex justify-content-between align-items-center">
            <a href="{{ route('articles.index') }}" class="btn text-white" style="background:#00C292;">
                {{ __('frontend.articles.btn_back_to_articles') }}
            </a>

            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse"
                data-bs-target="#article-comments" aria-expanded="false" aria-controls="article-comments">
                💬 {{ trans_choice('frontend.comments.counter.label', $commentsCount, ['count' => $commentsCount]) }}
            </button>
        </div>

        <div class="mt-4">
            <form action="{{ route('comments.store', $article->id) }}" method="POST">
                @csrf

                <div class="mb-2 d-flex justify-content-between align-items-center">
                    <label class="form-label mb-0">{{ __('frontend.comments.add_label') }}</label>
                    @if ($commentsCount > 0)
                        <small class="text-muted">
                            {{ trans_choice('frontend.comments.counter.so_far', $commentsCount, ['count' => $commentsCount]) }}
                        </small>
                    @endif
                </div>

                <div class="input-group">
                    <textarea name="body" rows="2" class="form-control @error('body') is-invalid @enderror"
                        placeholder="{{ __('frontend.comments.add_placeholder') }}">{{ old('body') }}</textarea>
                    <button class="btn text-white" style="background:#00C292;">
                        {{ __('frontend.comments.send') }}
                    </button>
                </div>

                @error('body')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </form>
        </div>
    </div>

    <div class="collapse" id="article-comments">
        <div class="card p-4">
            <h5 class="mb-3">{{ __('frontend.comments.heading') }}</h5>

            @if ($comments->isEmpty())
                <p class="text-muted">{{ __('frontend.comments.none') }}</p>
            @else
                <ul class="list-unstyled mb-0">
                    @foreach ($comments as $comment)
                        <li class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $comment->user->name ?? __('frontend.states.user_fallback') . $comment->user_id }}</strong>
                                    <small class="text-muted ms-2">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>

                            <p class="mb-1 mt-2">{{ $comment->body }}</p>

                            @if ($comment->user_id === auth()->id())
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                    onsubmit="return confirm('{{ __('frontend.comments.confirm_delete') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        {{ __('frontend.articles.btn_delete') }}
                                    </button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
