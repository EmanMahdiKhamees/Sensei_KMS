@extends('frontend.layouts.app')

@section('title', __('frontend.articles.my_title'))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">{{ __('frontend.articles.my_heading') }}</h3>

        <form method="GET" action="{{ route('articles.my') }}" class="d-flex" style="gap: 0.5rem;">
            <input type="text" name="q" class="form-control form-control-sm"
                placeholder="{{ __('frontend.articles.search_my_placeholder') }}" value="{{ request('q') }}">
            <button class="btn btn-sm text-white">
                {{ __('frontend.categories.btn_search') }}
            </button>
        </form>
    </div>

    @if ($articles->isEmpty())
        <p class="text-muted">{{ __('frontend.articles.no_my_articles') }}</p>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>{{ __('frontend.articles.table_title') }}</th>
                        <th>{{ __('frontend.articles.table_status') }}</th>
                        <th>{{ __('frontend.articles.table_created') }}</th>
                        <th>{{ __('frontend.articles.table_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($articles as $article)
                        <tr>
                            <td>{{ $article->title }}</td>
                            <td>
                                @php
                                    $status = $article->status;
                                    $badgeClass = 'secondary';

                                    if ($status === 'draft') {
                                        $badgeClass = 'secondary';
                                    } elseif ($status === 'pending') {
                                        $badgeClass = 'warning';
                                    } elseif ($status === 'published') {
                                        $badgeClass = 'success';
                                    } elseif ($status === 'rejected') {
                                        $badgeClass = 'danger';
                                    }
                                @endphp

                                <span class="badge bg-{{ $badgeClass }}">
                                    {{ __('frontend.articles.status_' . $status) }}
                                </span>
                            </td>
                            <td>{{ $article->created_at->format('Y-m-d') }}</td>
                            <td class="d-flex" style="gap: 0.25rem;">
                                <a href="{{ route('articles.show', $article->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    {{ __('frontend.articles.btn_view') }}
                                </a>

                                @if (in_array($article->status, ['draft', 'pending']))
                                    <a href="{{ route('articles.edit', $article->id) }}"
                                        class="btn btn-sm btn-outline-secondary">
                                        {{ __('frontend.articles.btn_edit') }}
                                    </a>
                                @endif

                                {{-- inside the actions cell --}}
                                {{-- Delete button (owner only) --}}
                                @if ($article->user_id === auth()->id())
                                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('{{ __('frontend.articles.confirm_delete') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            {{ __('frontend.articles.btn_delete') ?? 'Delete' }}
                                        </button>
                                    </form>
                                @endif

                                @if ($article->status === 'draft')
                                    <form action="{{ route('articles.submit', $article->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success">
                                            {{ __('frontend.articles.btn_submit') }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
