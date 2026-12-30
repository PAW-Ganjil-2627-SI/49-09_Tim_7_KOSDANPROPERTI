<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Admin Kos', 'staff' => 'Staff Kos'] as $role => $name) {
            DB::table('users')->updateOrInsert(
                ['email' => $role.'@kos.test'],
                ['name' => $name, 'username' => $role, 'role' => $role,
                 'password' => Hash::make('password'), 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
