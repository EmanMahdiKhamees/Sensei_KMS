@extends('admin.layouts.admin')

@section('title', __('admin.Add User'))

@section('content')

    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 style="font-weight:600; margin:0;">{{ __('admin.Add User') }}</h4>
                </div>

                <div style="display:flex; gap:8px; align-items:center;">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-info" style="padding:6px 12px;">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <button type="submit" form="user-create-form" class="btn btn-sm btn-success" style="padding:6px 12px;">
                        <i class="notika-icon notika-plus"></i> {{ __('admin.Add') }}
                    </button>
                </div>
            </div>

            <hr>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ __('admin.Please fix the errors below.') }}
                </div>
            @endif

            {{-- Form --}}
            <form id="user-create-form" action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <div class="row" style="display:flex;  gap:20px;">

                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.Name') }}</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror">

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.Email') }}</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror">

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.Password') }}</label>
                        <input type="text" name="password" value="{{ old('password') }}"
                            class="form-control @error('password') is-invalid @enderror">

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.Role') }}</label>

                        <select name="role" class="form-control @error('role') is-invalid @enderror">
                            <option value="">{{ __('admin.Select role') }}</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>

                        @error('role')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

            </form>

        </div>
    </div>

    <div style="height:100px;"></div>

@endsection
