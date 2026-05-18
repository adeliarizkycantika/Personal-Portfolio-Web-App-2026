<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->createAdminUser();

        $this->call([
            ProfileSeeder::class,
            SkillSeeder::class,
            ProjectSeeder::class,
        ]);
    }

    private function createAdminUser(): void
    {
        $email = 'admin@admin.com';

        $data = [
            'name' => 'Admin',
            'email' => $email,
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $data['role'] = 'admin';
        }

        if (Schema::hasColumn('users', 'is_admin')) {
            $data['is_admin'] = true;
        }

        if (Schema::hasColumn('users', 'is_active')) {
            $data['is_active'] = true;
        }

        $userExists = DB::table('users')
            ->where('email', $email)
            ->exists();

        if ($userExists) {
            DB::table('users')
                ->where('email', $email)
                ->update($data);

            return;
        }

        $data['created_at'] = now();

        DB::table('users')->insert($data);
    }
}