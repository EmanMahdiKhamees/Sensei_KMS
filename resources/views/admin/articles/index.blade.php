@extends('admin.layouts.admin')

@section('title', __('admin.Articles'))

@section('content')
    <div class="card" style="margin-top:40px;">
        <div class="card-body">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                {{-- Title --}}
                <h4 class="mb-0">{{ __('admin.Articles') }}</h4>

                {{-- Search --}}
                <form method="GET" action="{{ route('admin.articles.index') }}" class="d-flex align-items-center gap-2">

                    <div class="input-group input-group-sm" style="width:100%; display:flex;">

                        {{-- Search --}}
                        <input type="text" name="q" value="{{ request('q') }}"
                            class="form-control form-control-sm" style="width:220px"
                            placeholder="{{ __('admin.Search articles...') }}">

                        {{-- Tag dropdown --}}
                        <select name="tag" class="form-control form-control-sm" style="width:180px">
                            <option value="">{{ __('admin.-- All Tags --') }}</option>
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->name }}" {{ request('tag') === $tag->name ? 'selected' : '' }}>
                                    #{{ $tag->name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Submit --}}
                        <button class="btn btn-sm btn-outline-secondary">
                            <i class="notika-icon notika-search"></i>
                            {{ __('admin.Search') }}
                        </button>

                        {{-- Clear filters --}}
                        @if (request()->filled('q') || request()->filled('tag'))
                            <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-danger">
                                {{ __('admin.Clear') }}
                            </a>
                        @endif

                    </div>
                </form>

                {{-- Actions --}}
                <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-success">
                    <i class="notika-icon notika-plus"></i>
                    {{ __('admin.Add Article') }}
                </a>

            </div>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('admin.Title') }}</th>
                        <th>{{ __('admin.Tags') }}</th>
                        <th>{{ __('admin.Author') }}</th>
                        <th>{{ __('admin.Category') }}</th>
                        <th>{{ __('admin.Status') }}</th>
                        <th>{{ __('admin.Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($articles as $a)
                        <tr>
                            <td>{{ $a->id }}</td>
                            <td>{{ $a->title }}</td>
                            <td>
                                @if ($a->tags->isNotEmpty())
                                    <div class="mt-1">
                                        @foreach ($a->tags as $tag)
                                            <span class="badge bg-secondary">#{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>{{ $a->author->name ?? '-' }}</td>
                            <td>{{ $a->category->name ?? '-' }}</td>
                            <td>{{ $a->status }}</td>
                            <td>
                                <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
                                    <a href="{{ route('admin.articles.show', $a->id) }}" class="btn btn-sm btn-info"
                                        style="padding:6px 12px;">
                                        <i class="notika-icon notika-eye"></i> {{ __('admin.View') }}
                                    </a>

                                    <a href="{{ route('admin.articles.edit', $a->id) }}" class="btn btn-sm btn-warning"
                                        style="padding:6px 12px;">
                                        <i class="notika-icon notika-edit"></i> {{ __('admin.Edit') }}
                                    </a>

                                    <form action="{{ route('admin.articles.destroy', $a->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('{{ __('admin.Move to trash?') }}')"
                                            class="btn btn-sm btn-danger" style="padding:6px 12px;">
                                            <i class="notika-icon notika-trash"></i> {{ __('admin.Trash') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3">
                {{ $articles->links() }}
            </div>
        </div>
    </div>
@endsection
