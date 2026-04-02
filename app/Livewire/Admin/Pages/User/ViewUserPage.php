<?php

namespace App\Livewire\Admin\Pages\User;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ViewUserPage extends Component
{

    #[Computed()]

    public function users()
    {
        return User::query()
            ->select('id', 'name', 'email', 'created_at')
            ->with('roles:id,name')
            ->get();
    }
    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.user.view-user-page');
    }
}
