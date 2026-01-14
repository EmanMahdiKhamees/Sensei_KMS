@extends('admin.layouts.admin')

@section('title', __('admin.Role Details'))

@section('content')
    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-4">
                <h3>{{ $role->name }}</h3>

                <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-info">
                    <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                </a>
            </div>

            <h5 class="mb-3">{{ __('admin.Permissions') }}</h5>

            <div style="display:flex; flex-wrap:wrap; gap:10px;">
                @forelse($role->permissions as $permission)
                    <span class="badge bg-secondary" style="padding:8px 12px; font-size:13px;">
                        {{ $permission->name }}
                    </span>
                @empty
                    <span class="text-muted">{{ __('admin.No permissions assigned.') }}</span>
                @endforelse
            </div>

        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
