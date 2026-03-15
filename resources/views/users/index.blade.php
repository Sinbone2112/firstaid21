@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Users</h1>
                        <p class="text-muted">View and manage system users</p>
                    </div>
                    <a href="{{ route('roles.assign-users') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Assign Users to Roles
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> User management functionality is coming soon.
                            <br>
                            <a href="{{ route('roles.assign-users') }}" class="btn btn-sm btn-primary mt-2">
                                <i class="fas fa-user-plus"></i> Assign Users to Roles
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
