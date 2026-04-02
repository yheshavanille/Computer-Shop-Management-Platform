<?php

namespace App\Livewire\Admin\Pages\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class CreateUserPage extends Component
{
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $selectedRoles = [];

    public function mount()
    {
        $this->selectedRoles = Role::select('id', 'name')->get();
    }

    //get all permissions name from the permissions table
    //validation of data from the user input/from model binding
    public function rules()
    {
        return [
            'name' => 'required|string|min:3|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'selectedRoles' => 'required|array|min:1',
        ];
    }


    public function messages()
    {
        return [
            'name.required' => 'The user name is required.',
            'name.unique' => 'The user name must be unique/already taken.',
            'password.required' => 'The password is required.',
            'password.confirmed' => 'The password confirmation does not match.',
            'selectedRoles.required' => 'Please select a role.',
        ];
    }


    //save method with validation, sanitization adn saving data to table
    public function save()
    {
        $this->validate();

        //sanitize
        $name = Str::of($this->name)->trim()->title()->lower();

        //1. create user
        $user = User::create([
            'name' => $name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        //2. sync permissions
        $user->assignRole($this->selectedRoles);

        session()->flash('success', 'User created successfully.');

        $this->reset([
            'name',
            'email',
            'password',
            'selectedRoles'
        ]);

        return redirect()->route('admin.user.view');
    }

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.user.create-user-page');
    }
}
