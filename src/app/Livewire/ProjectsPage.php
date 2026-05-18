<?php

namespace App\Livewire;

use App\Models\Project;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ProjectsPage extends Component
{
    public string $status = 'all';

    public function render()
    {
        $projects = Project::query()
            ->when($this->status !== 'all', function ($query) {
                $query->where('status', $this->status);
            })
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('livewire.projects-page', [
            'projects' => $projects,
            'title' => 'Showcase Project',
        ]);
    }
}