<?php

namespace App\Livewire\Admin\Pages\Role;

use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateRolePage extends Component
{
    public $name;
    public $selectedPermissions = [];
    public $permissions;

    public function mount()
    {
        $this->permissions = $this->permissions(); //call inside the mount/constructor method
    }

    //get all permissions name from the permissions table
    #[Computed()]
    public function permissions()
    {
        return Permission::select('id', 'name')->get();
    }


    //validation of data from the user input/from model binding
    public function rules()
    {
        return [
            'name' => 'required|string|min:3|unique:roles,name',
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

        //1. create role
        $role = Role::create([
            'name' => $roleName
        ]);

        //2. sync permissions
        $role->syncPermissions(Permission::whereIn('name', $this->selectedPermissions)->pluck('name')->toArray());

        session()->flash('success', 'Role created successfully.');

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
