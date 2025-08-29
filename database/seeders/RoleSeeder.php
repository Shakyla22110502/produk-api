<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Buat role jika belum ada
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'api']);
        $userRole  = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'api']);

        // Buat akun admin jika belum ada
        $admin = User::where('email', 'admin@gmail.com')->first();
        if (!$admin) {
            $admin = User::create([
                'name'     => 'Admin',
                'email'    => 'admin@gmail.com',
                'password' => Hash::make('password'),
            ]);
        }

        // Assign role admin jika belum ada
        if (!$admin->hasRole('admin')) {
            $admin->assignRole($adminRole);
        }
    }
}
