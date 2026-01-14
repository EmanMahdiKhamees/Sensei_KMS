@extends('admin.layouts.admin')

@section('title', __('admin.Edit Role'))

@section('content')
    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-4">
                <h4>{{ __('admin.Edit Role') }}</h4>

                <div>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-sm btn-info">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <button form="role-form" class="btn btn-sm btn-success">
                        <i class="notika-icon notika-plus"></i> {{ __('admin.Save') }}
                    </button>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ __('admin.Please fix the errors below.') }}
                </div>
            @endif

            <form id="role-form" method="POST" action="{{ route('admin.roles.update', $role->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">{{ __('admin.Role Name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $role->name) }}"
                        class="form-control @error('name') is-invalid @enderror">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <h5>{{ __('admin.Permissions') }}</h5>

                <div class="row">
                    @foreach ($permissions as $group => $items)
                        <div class="col-md-4">
                            <strong>{{ ucfirst($group) }}</strong>
                            @foreach ($items as $permission)
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                        @checked(
                                            old('permissions')
                                                ? in_array($permission->name, old('permissions', []))
                                                : $role->hasPermissionTo($permission->name)
                                        )>
                                    <label class="form-check-label">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                            <br>
                        </div>
                    @endforeach
                </div>

                @error('permissions')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

            </form>
        </div>
    </div>

    <div style="height:100px;"></div>
@endsection
