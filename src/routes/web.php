<?php

use App\Livewire\ContactPage;
use App\Livewire\HomePage;
use App\Livewire\ProjectDetailPage;
use App\Livewire\ProjectsPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)
    ->name('home');

Route::get('/projects', ProjectsPage::class)
    ->name('projects.index');

Route::get('/projects/{project:slug}', ProjectDetailPage::class)
    ->name('projects.show');

Route::get('/contact', ContactPage::class)
    ->name('contact');

Route::view('/test', 'test')
    ->name('test');