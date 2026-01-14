@extends('admin.layouts.admin')

@section('title', __('admin.Users'))

@section('content')
    <div style="margin-top:50px;"></div>

    @if (session('generated_token'))
        <div class="alert alert-warning">
            <strong>⚠️ {{ __('admin.api_token_copy_now') }}:</strong><br>

            <code style="word-break: break-all;">
                {{ session('generated_token') }}
            </code>

            <div class="mt-2 text-danger">
                {{ __('admin.api_token_one_time_notice') }}
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <h4 class="mb-0">{{ __('admin.Users') }}</h4>

                <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex align-items-center">

                    <div class="input-group input-group-sm" style="width:240px; display:flex;">

                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="{{ __('admin.Search users...') }}">
                        <button class="btn btn-outline-secondary">
                            <i class="notika-icon notika-search"></i>
                        </button>
                    </div>

                </form>

                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-success">
                    <i class="notika-icon notika-plus"></i>
                    {{ __('admin.Add User') }}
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
                            <th>{{ __('admin.Email') }}</th>
                            <th>{{ __('admin.Role') }}</th>
                            <th>{{ __('admin.Created') }}</th>
                            <th class="text-end">{{ __('admin.Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $user->getRoleNames()->first() }}
                                    </span>
                                </td>
                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-info"
                                            style="padding:6px 12px;">
                                            <i class="notika-icon notika-eye"></i> {{ __('admin.View') }}
                                        </a>

                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning"
                                            style="padding:6px 12px;">
                                            <i class="notika-icon notika-edit"></i> {{ __('admin.Edit') }}
                                        </a>

                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('{{ __('admin.Move this user to trash?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" style="padding:6px 12px;">
                                                <i class="notika-icon notika-trash"></i> {{ __('admin.Trash') }}
                                            </button>
                                        </form>

                                        
                                        <form action="{{ route('admin.users.issue-token', $user->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-dark"
                                                onclick="return confirm('{{ __('admin.confirm_generate_token') }}')"
                                                style="padding:6px 12px;">
                                                <i class="notika-icon notika-key"></i> Token
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">{{ __('admin.No users found.') }}</td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $users->links() }}
            </div>

        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
