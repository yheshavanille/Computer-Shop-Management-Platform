<?php

namespace App\Livewire\Admin\Pages\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class EditUserPage extends Component
{
    public $userId;
    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $roles;
    public $selectedRoles = [];

    public function mount($userId)
    {
        $this->userId = $userId;
        $user = User::findOrFail($userId);
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedRoles = $user->roles()->pluck('id')->toArray();
        $this->roles = Role::select('id', 'name')->get();
    }

    public function rules()
    {
        return [
            'name' => 'required|string|min:3|unique:users,name,' . $this->userId,
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => 'nullable|min:6|confirmed',
            'selectedRoles' => 'required|array|min:1',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The user name is required.',
            'name.unique' => 'The user name must be unique/already taken.',
            'email.required' => 'The email is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.unique' => 'The email must be unique/already taken.',
            'password.confirmed' => 'The password confirmation does not match.',
            'selectedRoles.required' => 'Please select a role.',
        ];
    }

    public function save()
    {
        $this->validate();

        $user = User::findOrFail($this->userId);

        $user->name = $this->name;
        $user->email = $this->email;

        if ($this->password) {
            $user->password = Hash::make($this->password);
        }

        $user->save();

        //sync roles
        $user->syncRoles($this->selectedRoles);

        session()->flash('success', 'User updated successfully.');

        return redirect()->route('admin.user.view');
    }
    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.pages.user.edit-user-page');
    }
}
