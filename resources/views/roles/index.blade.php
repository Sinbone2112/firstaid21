@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Roles</h1>
                        <p class="text-muted">View and manage user roles</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('roles.assign-users') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Assign Users to Roles
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Roles Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        @if($roles->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Guard</th>
                                            <th>Permissions</th>
                                            <th>Users Count</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($roles as $role)
                                            <tr>
                                                <td>#{{ $role->id }}</td>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ $role->name }}
                                                    </span>
                                                </td>
                                                <td>{{ $role->guard_name }}</td>
                                                <td>
                                                    @if($role->permissions->count() > 0)
                                                        <div class="d-flex flex-wrap gap-1">
                                                            @foreach($role->permissions->take(3) as $permission)
                                                                <span class="badge bg-info">
                                                                    {{ $permission->name }}
                                                                </span>
                                                            @endforeach
                                                            @if($role->permissions->count() > 3)
                                                                <span class="badge bg-secondary">
                                                                    +{{ $role->permissions->count() - 3 }} more
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No permissions</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-secondary">
                                                        {{ $role->users->count() }}
                                                    </span>
                                                </td>
                                                <td>{{ $role->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('roles.edit', $role) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i> Edit Permissions
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-user-lock fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No roles found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
