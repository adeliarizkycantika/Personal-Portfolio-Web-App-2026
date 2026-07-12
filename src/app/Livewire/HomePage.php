<?php

namespace App\Livewire;

use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Portfolio')]
class HomePage extends Component
{
    public string $name = '';

    public string $email = '';

    public string $subject = '';

    public string $message = '';

    public bool $success = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        ContactMessage::create($validated);

        $this->reset([
            'name',
            'email',
            'subject',
            'message',
        ]);

        $this->success = true;
    }

    public function render()
    {
        return view('livewire.home-page', [
            'profile' => Profile::query()->first(),

            'skills' => Skill::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),

            'featuredProjects' => Project::query()
                ->where('featured', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(3)
                ->get(),
        ]);
    }
}