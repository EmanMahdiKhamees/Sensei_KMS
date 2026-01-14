@extends('admin.layouts.admin')

@section('title', __('admin.Deleted Users'))

@section('content')
    {{-- مسافة من أعلى الصفحة --}}
    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <div>
                    <h4 class="mb-0">{{ __('admin.Deleted Users') }}</h4>
                </div>

                {{-- Search --}}
                <form method="GET" action="{{ route('admin.users.trash') }}" class="d-flex align-items-center">
                    <div class="input-group input-group-sm" style="width:240px; display:flex;">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="{{ __('admin.Search users...') }}">
                        <button class="btn btn-outline-secondary">
                            <i class="notika-icon notika-search"></i>
                        </button>
                    </div>
                </form>

                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-info">
                    <i class="notika-icon notika-left-arrow"></i>
                    {{ __('admin.Back to Users') }}
                </a>

            </div>

            <hr>

            {{-- Table --}}
            <div class="custom-card">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('admin.Name') }}</th>
                            <th>{{ __('admin.Email') }}</th>
                            <th>{{ __('admin.Deleted At') }}</th>
                            <th class="text-end">{{ __('admin.Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>

                                <td>
                                    <strong>{{ $user->name }}</strong>
                                </td>

                                <td class="text-muted">
                                    {{ $user->email }}
                                </td>

                                <td class="text-muted">
                                    {{ $user->deleted_at->format('Y-m-d H:i') }}
                                </td>

                                <td class="text-end">
                                    <div style="display:flex; gap:8px; justify-content:flex-end;">

                                        {{-- Restore --}}
                                        <form action="{{ route('admin.users.restore', $user->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-success">
                                                <i class="notika-icon notika-refresh"></i>
                                                {{ __('admin.Restore') }}
                                            </button>
                                        </form>

                                        {{-- Force delete --}}
                                        @role('admin')
                                            <form action="{{ route('admin.users.forceDelete', $user->id) }}" method="POST"
                                                onsubmit="return confirm('{{ __('admin.Permanent delete? This cannot be undone.') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="notika-icon notika-trash"></i>
                                                    {{ __('admin.Delete Permanently') }}
                                                </button>
                                            </form>
                                        @endrole

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    {{ __('admin.Trash is empty.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

    {{-- مسافة أسفل الصفحة --}}
    <div style="height:100px;"></div>
@endsection
