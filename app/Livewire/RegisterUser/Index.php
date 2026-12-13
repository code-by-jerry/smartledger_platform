<?php

namespace App\Livewire\RegisterUser;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Index extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public string $role = 'staff';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|same:password_confirmation',
        'role' => 'required|in:owner,staff,viewer',
    ];

    public function mount()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }

    public function save()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $this->validate();

        $business = auth()->user()->ensureBusiness();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'email_verified_at' => now(),
            'business_id' => $business->id,
            'role' => $this->role,
        ]);

        session()->flash('success', 'Staff user created successfully!');

        $this->reset(['name', 'email', 'password', 'password_confirmation']);
        $this->role = 'staff';

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.register-user.index')->layout('layouts.guest');
    }
}
