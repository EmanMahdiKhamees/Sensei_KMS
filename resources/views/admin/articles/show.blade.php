@extends('admin.layouts.admin')

@section('title', __('admin.Article Details'))

@section('content')

    {{-- تحسين المسافات لكل أقسام الصفحة --}}
    <style>
        .section-title {
            margin-top: 35px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .section-block {
            margin-bottom: 25px;
        }
    </style>

    {{-- مسافة من أعلى الصفحة --}}
    <div style="margin-top: 50px"></div>

    <div class="card">
        <div class="card-body">

            {{-- Header / Title --}}
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 style="font-weight:600; margin:10px;">{{ __('admin.Article Details') }}</h4>
                    <small class="text-muted" style="font-size: 20px">
                        {{ $article->created_at->format('Y-m-d') }} —
                        {{ $article->author->name ?? '-' }}
                    </small>
                </div>

                {{-- Buttons --}}
                <div style="display: flex; gap: 8px; align-items: center; white-space: nowrap; margin-top: 10px;">

                    <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-info" style="padding:6px 12px;">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-warning"
                        style="padding:6px 12px;">
                        <i class="notika-icon notika-edit"></i> {{ __('admin.Edit') }}
                    </a>

                    @role('admin')
                        <form method="POST" action="{{ route('admin.articles.destroy', $article->id) }}"
                            onsubmit="return confirm('{{ __('admin.Move to trash?') }}');" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" style="padding:6px 12px;">
                                <i class="notika-icon notika-trash"></i> {{ __('admin.Trash') }}
                            </button>
                        </form>
                    @endrole

                </div>
            </div>

            <hr>

            <div class="custom-card">

                <h5 class="section-title">{{ __('admin.Tags') }}</h5>
                <div class="section-block">
                    @forelse ($article->tags as $tag)
                        <span class="badge bg-info">#{{ $tag->name }}</span>
                    @empty
                        <span class="text-muted">{{ __('admin.No tags') }}</span>
                    @endforelse
                </div>

                {{-- Short Description --}}
                <h5 class="section-title">{{ __('admin.Short description') }}</h5>
                <p>{{ $article->short_description ?? '-' }}</p>

                {{-- Content --}}
                <h5 class="section-title">{{ __('admin.Content') }}</h5>
                <div class="section-block">
                    {!! nl2br(e($article->content ?? '-')) !!}
                </div>

                {{-- Attachment --}}
                @if ($article->attachment_path)
                    <h5 class="section-title">{{ __('admin.Attachment') }}</h5>
                    <div class="section-block">
                        @php
                            $isImage = preg_match('/\.(png|jpe?g|gif|webp)$/i', $article->attachment_path);
                        @endphp

                        @if ($isImage)
                            <img src="{{ asset('storage/' . $article->attachment_path) }}" alt="attachment"
                                class="img-fluid mb-2 rounded" width="220">
                        @else
                            <a href="{{ asset('storage/' . $article->attachment_path) }}" class="btn btn-sm btn-primary"
                                target="_blank">
                                <i class="notika-icon notika-download"></i> {{ __('admin.Download') }}
                            </a>
                        @endif
                    </div>
                @endif

            </div>
            <hr>

            {{-- Meta --}}
            <p class="text-muted section-block">
                <strong>{{ __('admin.Category') }}:</strong> {{ $article->category->name ?? '-' }} |
                <strong>{{ __('admin.Status') }}:</strong> {{ $article->status }}
            </p>

        </div>
    </div>

@endsection
