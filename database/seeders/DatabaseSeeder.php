<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */

    public function run(): void
    {
        // Insert Role secara manual agar ID pasti
        DB::table('roles')->updateOrInsert(
            ['role_name' => 'Admin']
        );

        DB::table('roles')->updateOrInsert(
            ['role_name' => 'Sales']
        );

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role_id' => 1,
            ]
        );

        // Sales
        User::updateOrCreate(
            ['email' => 'sales@example.com'],
            [
                'name' => 'Sales User',
                'password' => Hash::make('password'),
                'role_id' => 2,
            ]
        );

        $this->call([
            ProductSeeder::class,
        ]);
    }
}
