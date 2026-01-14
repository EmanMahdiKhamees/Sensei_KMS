@extends('admin.layouts.admin')

@section('title', __('admin.Edit User'))

@section('content')
    {{-- مسافة من أعلى الصفحة --}}
    <div style="margin-top: 50px;"></div>

    <div class="card">
        <div class="card-body">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 style="font-weight:600; margin:10px;">
                        {{ __('admin.Edit User') }}
                    </h4>
                    <small class="text-muted">
                        {{ $user->created_at->format('Y-m-d') }}
                    </small>
                </div>

                <div style="display:flex; gap:8px; align-items:center; white-space:nowrap;">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-info" style="padding:6px 12px;">
                        <i class="notika-icon notika-left-arrow"></i> {{ __('admin.Back') }}
                    </a>

                    <button type="submit" form="user-edit-form" class="btn btn-sm btn-primary" style="padding:6px 12px;">
                        <i class="notika-icon notika-disk"></i> {{ __('admin.Save changes') }}
                    </button>

                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                        onsubmit="return confirm('{{ __('admin.Delete this user?') }}');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" style="padding:6px 12px;">
                            <i class="notika-icon notika-trash"></i> {{ __('admin.Delete') }}
                        </button>
                    </form>
                </div>
            </div>

            <hr>

            {{-- Success message --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Form --}}
            <form id="user-edit-form" action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row custom-card">

                    {{-- Name --}}
                    <div class="col-md-6" style="margin-bottom:20px;">
                        <label class="form-label">{{ __('admin.Name') }}</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="form-control @error('name') is-invalid @enderror">

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6" style="margin-bottom:20px;">
                        <label class="form-label">{{ __('admin.Email') }}</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="form-control @error('email') is-invalid @enderror">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="col-md-6" style="margin-bottom:20px;">
                        <label class="form-label">{{ __('admin.Password') }}</label>
                        <input type="password" name="password" class="form-control"
                            placeholder="{{ __('admin.Leave blank to keep current password') }}">

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="col-md-6">
                        <label class="form-label">{{ __('admin.Role') }}</label>

                        <select name="role" class="form-control @error('role') is-invalid @enderror">

                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}"
                                    {{ old('role', $user->getRoleNames()->first()) === $role->name ? 'selected' : '' }}>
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

    {{-- مسافة أسفل الصفحة --}}
    <div style="height:100px;"></div>
@endsection
