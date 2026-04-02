<?php

namespace App\Livewire\Admin\Pages\Role;

use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class EditRolePage extends Component
{
    public $name;
    public $role;
    public $permissions = [];
    public $selectedPermissions = [];

    public function mount(Role $role)
    {
        $this->role = $role;
        $this->name = $role->name;
        $this->permissions = Permission::select('id', 'name')->get();
    }
    //validation of data from the user input/from model binding
    public function rules()
    {
        return [
            'name' => 'required|string|min:3',
            'selectedPermissions' => 'required|array|min:1',
            'selectedPermissions.*' => 'exists:permissions,name',
        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'The role name is required.',
            'name.unique' => 'The role name must be unique/already taken.',
            'selectedPermissions.required' => 'Please select at least one permission.',
        ];
    }


    //save method with validation, sanitization adn saving data to table
    public function save()
    {
        $this->validate();

        //sanitize
        $roleName = Str::of($this->name)->trim()->title()->lower();

        $this->role->update([
            'name' => $roleName,
        ]);



        //2. sync permissions
        $this->role->syncPermissions($this->selectedPermissions);

        session()->flash('success', 'Role updated successfully.');

        $this->reset([
            'name',
            'selectedPermissions'
        ]);

        return redirect()->route('admin.role.view');
    }

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.role.create-role-page');
    }
}
