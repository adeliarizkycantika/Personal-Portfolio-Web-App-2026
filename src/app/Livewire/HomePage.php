<?php

namespace App\Livewire;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class HomePage extends Component
{
    public function render()
    {
        return view('livewire.home-page', [
            'profile' => Profile::query()->first(),
            'skills' => Skill::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'featuredProjects' => Project::query()
                ->where('featured', true)
                ->orderBy('sort_order')
                ->latest()
                ->take(3)
                ->get(),
            'title' => 'Home',
        ]);
    }
}