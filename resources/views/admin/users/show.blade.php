@extends('admin.layouts.admin')

@section('title', __('admin.User Details'))

@section('content')
    <div style="margin-top:50px;"></div>

    @php
        $name = $user->name;
        $email = $user->email;
        $created_at = $user->created_at;
    @endphp

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 style="font-weight:600; margin:0;">
                        {{ $name ?? __('admin.Untitled') }}
                    </h3>

                    <small class="text-muted">
                        {{ $user->created_at->format('Y-m-d') }}
                    </small>
                </div>

                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-info">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                        <i class="notika-icon notika-edit"></i> {{ __('admin.Edit') }}
                    </a>

                </div>
            </div>
            <br>

            {{-- User Details --}}
            <div class="custom-card">
                <h5>{{ __('admin.User Details') }}</h5>

                <div class="mb-3">
                    <strong class="text-muted">{{ __('admin.Name') }}</strong>
                    <div class="mt-1">
                        {{ $user->name ?? '-' }}
                    </div>
                </div>
                <br>

                <div class="mb-3">
                    <strong class="text-muted">{{ __('admin.Email') }}</strong>
                    <div class="mt-1">
                        {{ $user->email ?? '-' }}
                    </div>
                </div>
                <br>

                <div class="mb-3">
                    <strong class="text-muted">{{ __('admin.Role') }}</strong>
                    <div class="mt-1">
                        {{ $user->getRoleNames()->first() ?? '-' }}
                    </div>
                </div>
                <br>

                <div class="mb-3">
                    <strong class="text-muted">{{ __('admin.Created at') }}</strong>
                    <div class="mt-1">
                        {{ $user->created_at->format('Y-m-d') ?? '-' }}
                    </div>
                </div>
                <br>
            </div>
        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
