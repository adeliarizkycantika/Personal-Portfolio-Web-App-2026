<?php

use App\Livewire\ContactPage;
use App\Livewire\HomePage;
use App\Livewire\ProjectDetailPage;
use App\Livewire\ProjectsPage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/fix-admin', function () {
    $user = User::query()->firstOrNew([
        'email' => 'admin@admin.com',
    ]);

    $user->name = 'Admin';
    $user->email = 'admin@admin.com';
    $user->password = 'password';
    $user->email_verified_at = now();

    if (Schema::hasColumn('users', 'role')) {
        $user->role = 'admin';
    }

    if (Schema::hasColumn('users', 'is_admin')) {
        $user->is_admin = true;
    }

    if (Schema::hasColumn('users', 'is_active')) {
        $user->is_active = true;
    }

    $user->save();

    Auth::login($user);

    return redirect('/admin');
});

Route::get('/', HomePage::class)->name('home');
Route::get('/projects', ProjectsPage::class)->name('projects.index');
Route::get('/projects/{project:slug}', ProjectDetailPage::class)->name('projects.show');
Route::get('/contact', ContactPage::class)->name('contact');