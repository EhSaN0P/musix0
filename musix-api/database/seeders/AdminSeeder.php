<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web',
        ]);

        $role = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin = User::firstOrCreate([
            'email' => 'admin@musix.local',
        ], [
            'name' => 'Musix Admin',
            'password' => Hash::make('password'),
        ]);

        $admin->assignRole($role);
    }
}
