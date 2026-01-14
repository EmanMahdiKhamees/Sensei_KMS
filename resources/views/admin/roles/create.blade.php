@extends('admin.layouts.admin')

@section('title', __('admin.Add Role'))

@section('content')
    <div style="margin-top:50px;"></div>

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-4">
                <h4>{{ __('admin.Add Role') }}</h4>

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

            <form id="role-form" method="POST" action="{{ route('admin.roles.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">{{ __('admin.Role Name') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror">

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <hr>

                <h5>{{ __('admin.Permissions') }}</h5>
                <hr>
                @error('permissions')
                    <div class="text-danger mb-2">{{ $message }}</div>
                @enderror

                <h5>{{ __('admin.Add New Permission (optional)') }}</h5>
                <div class="row mb-3 align-items-center">
                    <div class="col-md-6">
                        <input type="text" id="new-permission-name" class="form-control"
                            placeholder="{{ __('admin.e.g: view reports') }}">
                    </div>

                    <div class="col-md-3">
                        <button type="button" class="btn btn-sm btn-primary" onclick="savePermission()">
                            <i class="notika-icon notika-plus"></i>
                            {{ __('admin.Save Permission') }}
                        </button>
                    </div>
                </div>

                {{-- <small class="text-muted">
                    {{ __('admin.This will save the permission immediately without creating the role.') }}
                </small> --}}
                <br><br><br>

                <div class="row">
                    @foreach ($permissions as $group => $items)
                        <div class="col-md-4">
                            <strong>{{ ucfirst($group) }}</strong>
                            @foreach ($items as $permission)
                                <div class="form-check">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                        class="form-check-input">
                                    <label class="form-check-label">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach
                            <br>
                        </div>
                    @endforeach
                </div>

            </form>
        </div>
    </div>

    <script>
        function savePermission() {
            const name = document.getElementById('new-permission-name').value.trim();

            if (!name) {
                alert('{{ __('admin.Please enter permission name') }}');
                return;
            }

            fetch("{{ route('admin.permissions.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        name
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('{{ __('admin.Permission added successfully') }}');
                        location.reload();
                    }
                })
                .catch(() => alert('{{ __('admin.Error saving permission') }}'));
        }
    </script>

    <div style="height:100px;"></div>
@endsection
