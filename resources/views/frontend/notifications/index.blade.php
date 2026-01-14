@extends('frontend.layouts.app')

@section('title', __('frontend.notifications.title'))

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">🔔 {{ __('frontend.notifications.title') }}</h4>

        @if ($notifications->count())
            <form method="POST" action="{{ route('notifications.clear') }}"
                onsubmit="return confirm('{{ __('frontend.notifications.clear_confirm') }}')" @csrf @method('DELETE') <button
                class="btn btn-sm btn-outline-danger">
                🗑️ {{ __('frontend.notifications.clear_all') }}
                </button>
            </form>
        @endif
    </div>

    @if ($notifications->isEmpty())
        <div class="alert alert-light text-center text-muted">
            {{ __('frontend.notifications.none') }}
        </div>
    @else
        <div class="list-group shadow-sm rounded-3 overflow-hidden">

            @foreach ($notifications as $n)
                <div class="list-group-item d-flex gap-3 py-3 align-items-start
                    {{ is_null($n->read_at) ? 'bg-light' : '' }}"
                    style="border-left:4px solid {{ is_null($n->read_at) ? '#00C292' : '#e9ecef' }}">

                    {{-- أيقونة --}}
                    <div class="flex-shrink-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px;background:#00C2921a;">
                            📰
                        </div>
                    </div>

                    {{-- المحتوى --}}
                    <a href="{{ route('articles.show', $n->data['article_id']) }}"
                        class="flex-grow-1 text-decoration-none text-dark">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $n->data['title'] }}</strong>
                            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                        </div>

                        <div class="text-muted small">
                            {{ __('frontend.notifications.category') }}:
                            <span class="badge rounded-pill" style="background:#00C2921a;color:#008f6b;">
                                {{ $n->data['category'] }}
                            </span>
                        </div>
                    </a>

                    {{-- زر الحذف --}}
                    <form method="POST" action="{{ route('notifications.delete', $n->id) }}"
                        onsubmit="return confirm('{{ __('frontend.notifications.delete_one_confirm') }}')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">
                            🗑️
                        </button>
                    </form>

                </div>
            @endforeach

        </div>
    @endif
@endsection
