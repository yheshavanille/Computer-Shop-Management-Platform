<?php

namespace App\Livewire\Admin\Pages\Role;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;

class ViewRolePage extends Component
{

    #[Computed()]
    public function roles()
    {
        return Role::with('permissions:id,name,created_at')->orderBy('id', 'desc')->get();
    }
    public function delete($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
    }

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.role.view-role-page');
    }
}
