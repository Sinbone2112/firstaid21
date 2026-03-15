@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Edit Role: {{ $role->name }}</h1>
                        <p class="text-muted">Manage permissions for this role</p>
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
                    <div class="card-body">
                        <form action="{{ route('roles.update', $role) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <h5 class="mb-3">Role Information</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Role Name</label>
                                        <input type="text" class="form-control" value="{{ $role->name }}" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Guard Name</label>
                                        <input type="text" class="form-control" value="{{ $role->guard_name }}" disabled>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-4">
                                <h5 class="mb-3">Permissions</h5>
                                <p class="text-muted">Select the permissions to assign to this role.</p>
                                
                                <div class="mb-3">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="selectAll">
                                        <i class="fas fa-check-square"></i> Select All
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll">
                                        <i class="fas fa-square"></i> Deselect All
                                    </button>
                                </div>

                                <div class="row">
                                    @php
                                        // Group permissions by their prefix (e.g., "view_", "create_", etc.)
                                        $groupedPermissions = [];
                                        foreach ($permissions as $permission) {
                                            $parts = explode('_', $permission->name);
                                            $prefix = count($parts) > 1 ? $parts[0] : 'other';
                                            if (!isset($groupedPermissions[$prefix])) {
                                                $groupedPermissions[$prefix] = [];
                                            }
                                            $groupedPermissions[$prefix][] = $permission;
                                        }
                                    @endphp

                                    @foreach($groupedPermissions as $prefix => $perms)
                                        <div class="col-md-6 mb-4">
                                            <div class="card border">
                                                <div class="card-header bg-light">
                                                    <strong>{{ ucfirst($prefix) }} Permissions</strong>
                                                </div>
                                                <div class="card-body">
                                                    @foreach($perms as $permission)
                                                        <div class="form-check mb-2">
                                                            <input 
                                                                class="form-check-input permission-checkbox" 
                                                                type="checkbox" 
                                                                name="permissions[]" 
                                                                value="{{ $permission->id }}" 
                                                                id="permission_{{ $permission->id }}"
                                                                {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                                                            >
                                                            <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                                {{ str_replace('_', ' ', $permission->name) }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if($permissions->isEmpty())
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> No permissions available.
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Permissions
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Select all permissions
            document.getElementById('selectAll').addEventListener('click', function() {
                document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
                    checkbox.checked = true;
                });
            });

            // Deselect all permissions
            document.getElementById('deselectAll').addEventListener('click', function() {
                document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
                    checkbox.checked = false;
                });
            });
        });
    </script>
@endpush
