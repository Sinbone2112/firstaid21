@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Assign Users to Roles</h1>
                        <p class="text-muted">Manage user role assignments</p>
                    </div>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Roles
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        @if($users->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Current Roles</th>
                                            <th>Assign Roles</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $user)
                                            <tr>
                                                <td>#{{ $user->id }}</td>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    @if($user->roles->count() > 0)
                                                        <div class="d-flex flex-wrap gap-1">
                                                            @foreach($user->roles as $role)
                                                                <span class="badge bg-primary">
                                                                    {{ $role->name }}
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No roles assigned</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <form action="{{ route('users.roles.update', $user) }}" method="POST" class="d-inline" id="form_{{ $user->id }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <select name="roles[]" class="form-select form-select-sm role-select" multiple style="min-width: 200px;" data-user-id="{{ $user->id }}">
                                                            @foreach($roles as $role)
                                                                <option value="{{ $role->id }}" 
                                                                    {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                                    {{ $role->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </form>
                                                </td>
                                                <td>
                                                    <button type="submit" form="form_{{ $user->id }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-save"></i> Update
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No users found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Select2 for role selection
            $('.role-select').select2({
                theme: 'bootstrap-5',
                placeholder: 'Select roles...',
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endpush
