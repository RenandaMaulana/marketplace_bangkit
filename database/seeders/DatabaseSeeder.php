<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Container\Attributes\DB;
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
        // User::factory(10)->create();

        DB::table('users')->insert([
            'nama' => 'Admin1',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'), // ganti password sesuai keinginan
            'role' => 'admin',
            'is_approved' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
