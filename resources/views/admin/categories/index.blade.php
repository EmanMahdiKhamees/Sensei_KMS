@extends('admin.layouts.admin')

@section('title', __('admin.Categories'))

@section('content')
    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h4 class="mb-0">{{ __('admin.Categories') }}</h4>

                <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex align-items-center">

                    <div class="input-group input-group-sm" style="width:240px; display:flex;">

                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="{{ __('admin.Search categories...') }}">
                        <button class="btn btn-outline-secondary">
                            <i class="notika-icon notika-search"></i>
                        </button>
                    </div>
                </form>

                <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success">
                    <i class="notika-icon notika-plus"></i>
                    {{ __('admin.New Category') }}
                </a>

            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('admin.Name') }}</th>
                            <th>{{ __('admin.Description') }}</th>
                            <th>{{ __('admin.Articles') }}</th>
                            <th>{{ __('admin.Created') }}</th>
                            <th class="text-end">{{ __('admin.Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $cat)
                            @php
                                $name = $cat->name;
                                $description = $cat->description;
                            @endphp

                            <tr>
                                <td>{{ $cat->id }}</td>
                                <td>{{ $name ?? '-' }}</td>
                                <td style="max-width:250px;">{{ Str::limit($description, 80) ?? '-' }}</td>
                                <td>{{ $cat->articles_count ?? 0 }}</td>
                                <td>{{ $cat->created_at->format('Y-m-d') }}</td>

                                <td>
                                    <div style="display:flex; gap:12px; align-items:center; white-space:nowrap;">
                                        <a href="{{ route('admin.categories.show', $cat->id) }}"
                                            class="btn btn-sm btn-info" style="padding:6px 12px;">
                                            <i class="notika-icon notika-eye"></i>{{ __('admin.View') }}
                                        </a>

                                        <a href="{{ route('admin.categories.edit', $cat->id) }}"
                                            class="btn btn-sm btn-warning" style="padding:6px 12px;">
                                            <i class="notika-icon notika-edit"></i>{{ __('admin.Edit') }}
                                        </a>

                                        <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}"
                                            style="display:inline-block;"
                                            onsubmit="return confirm('{{ __('admin.Delete this category?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" style="padding:6px 12px;">
                                                <i class="notika-icon notika-trash"></i>{{ __('admin.Trash') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ __('admin.No categories yet.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $categories->links() }}
            </div>

        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
