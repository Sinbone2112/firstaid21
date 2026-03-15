@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Permissions</h1>
                        <p class="text-muted">View and manage system permissions</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Permissions Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body p-0">
                        @if($permissions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Guard</th>
                                            <th>Roles</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($permissions as $permission)
                                            <tr>
                                                <td>#{{ $permission->id }}</td>
                                                <td>
                                                    <span class="badge bg-success">
                                                        {{ $permission->name }}
                                                    </span>
                                                </td>
                                                <td>{{ $permission->guard_name }}</td>
                                                <td>
                                                    @if($permission->roles->count() > 0)
                                                        <div class="d-flex flex-wrap gap-1">
                                                            @foreach($permission->roles->take(3) as $role)
                                                                <span class="badge bg-primary">
                                                                    {{ $role->name }}
                                                                </span>
                                                            @endforeach
                                                            @if($permission->roles->count() > 3)
                                                                <span class="badge bg-secondary">
                                                                    +{{ $permission->roles->count() - 3 }} more
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No roles</span>
                                                    @endif
                                                </td>
                                                <td>{{ $permission->created_at->format('M d, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-key fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No permissions found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
