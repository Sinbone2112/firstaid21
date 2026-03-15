<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view_dashboard',
            'view_accident_reports',
            'create_accident_reports',
            'view_own_accident_reports',
            'review_accident_reports',
            'create_clinical_reviews',
            'update_clinical_reviews',
            'view_emergency_dispatches',
            'create_emergency_dispatches',
            'update_emergency_dispatches',
            'view_analytics',
            'view_notifications',
            'manage_users',
            'list roles',
            'list permissions',
            'list users'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $reporterRole = Role::firstOrCreate(['name' => 'reporter']);
        $healthcareProfessionalRole = Role::firstOrCreate(['name' => 'healthcare_professional']);
        $emergencyTeamRole = Role::firstOrCreate(['name' => 'emergency_team']);

        // Assign permissions to roles
        // Admin gets all permissions
        $adminRole->givePermissionTo(Permission::all());

        // Reporter permissions
        $reporterRole->givePermissionTo([
            'view_dashboard',
            'view_own_accident_reports',
            'create_accident_reports',
            'view_notifications',
        ]);

        // Healthcare Professional permissions
        $healthcareProfessionalRole->givePermissionTo([
            'view_dashboard',
            'view_accident_reports',
            'review_accident_reports',
            'create_clinical_reviews',
            'update_clinical_reviews',
            'view_notifications',
        ]);

        // Emergency Team permissions
        $emergencyTeamRole->givePermissionTo([
            'view_dashboard',
            'view_accident_reports',
            'view_emergency_dispatches',
            'create_emergency_dispatches',
            'update_emergency_dispatches',
            'view_notifications',
        ]);
    }
}
