<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $this->createAdminUser();
        $this->createProfile();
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

    private function createProfile(): void
    {
        $email = 'adeliarizkycantikaa@gmail.com';

        $data = [
            'name' => 'Adelia Rizky Cantika',
            'headline' => 'Fullstack Developer | Laravel | Livewire | Filament V3',
            'bio' => 'Saya adalah Fullstack Developer',
            'email' => $email,
            'phone' => '081617641959',
            'location' => 'Tangerang',
            'avatar_url' => 'https://cdn.phototourl.com/free/2026-05-18-2677498c-815b-4519-a1b7-20bfde0354c8.jpg',
            'github_url' => 'https://github.com/adeliarizkycantika',
            'linkedin_url' => null,
            'website_url' => 'https://www.instagram.com/yyzc.adelia_?igsh=emF3d3B3M2tmbWE=',
            'updated_at' => now(),
        ];

        $profileId = DB::table('profiles')->value('id');

        if ($profileId) {
            DB::table('profiles')
                ->where('id', $profileId)
                ->update($data);

            DB::table('profiles')
                ->where('id', '!=', $profileId)
                ->delete();

            return;
        }

        $data['created_at'] = now();

        DB::table('profiles')->insert($data);
    }
}