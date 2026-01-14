@extends('admin.layouts.admin')

@section('title', __('admin.Roles'))

@section('content')
    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>{{ __('admin.Roles') }}</h4>

                <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-success">
                    <i class="notika-icon notika-plus"></i> {{ __('admin.Add Role') }}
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
                            <th>{{ __('admin.Users') }}</th>
                            <th>{{ __('admin.Permissions') }}</th>
                            <th class="text-end">{{ __('admin.Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr>
                                <td>{{ $role->id }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $role->name }}</span>
                                </td>
                                <td>{{ $role->users_count }}</td>
                                <td>{{ $role->permissions->count() }}</td>
                                <td>
                                    <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">

                                        <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-sm btn-info"
                                            style="padding:6px 12px;">
                                            <i class="notika-icon notika-eye"></i> {{ __('admin.View') }}
                                        </a>

                                        @if ($role->name !== 'admin')
                                            <a href="{{ route('admin.roles.edit', $role) }}"
                                                class="btn btn-sm btn-warning" style="padding:6px 12px;">
                                                <i class="notika-icon notika-edit"></i> {{ __('admin.Edit') }}
                                            </a>

                                            <form action="{{ route('admin.roles.destroy', $role) }}" method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('{{ __('admin.Delete this role?') }}')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-sm btn-danger" style="padding:6px 12px;">
                                                    <i class="notika-icon notika-trash"></i> {{ __('admin.Delete') }}
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $roles->links() }}
        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
