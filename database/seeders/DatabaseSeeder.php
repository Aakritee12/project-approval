<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'dashboard.view',
            'projects.view',
            'projects.create',
            'projects.edit',
            'projects.delete',
            'projects.approve',
            'projects.reject',
            'projects.bulk-action',
            'audit.view',
            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole  = Role::firstOrCreate(['name' => 'user',  'guard_name' => 'web']);

        // Assign all permissions to admin
        $adminRole->syncPermissions($permissions);

        // Assign user permissions
        $userRole->syncPermissions([
            'dashboard.view',
            'projects.view',
            'projects.create',
            'projects.edit',
        ]);

        // Create admin user
        $adminPassword = Str::random(16);
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'System Admin',
                'password' => Hash::make($adminPassword),
            ]
        );
        $admin->assignRole('admin');

        // Create demo user
        $demoUser = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );
        $demoUser->assignRole('user');

        // Print credentials to console
        $this->command->newLine();
        $this->command->info('════════════════════════════════════════');
        $this->command->info('  PROJECT APPROVAL — SEEDER COMPLETE');
        $this->command->info('════════════════════════════════════════');
        $this->command->info('  Admin: admin@example.com');
        $this->command->info("  Admin Password: {$adminPassword}");
        $this->command->info('────────────────────────────────────────');
        $this->command->info('  User:  user@example.com');
        $this->command->info('  User Password: password');
        $this->command->info('════════════════════════════════════════');
        $this->command->newLine();
        $this->command->warn('  ⚠ Save the admin password — it will not be shown again!');
        $this->command->newLine();
    }
}
