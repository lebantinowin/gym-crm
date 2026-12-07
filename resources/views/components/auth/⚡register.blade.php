<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $fitness_goal = '';

    public function register(): mixed
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'fitness_goal' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'fitness_goal' => $data['fitness_goal'] ?: 'General fitness',
            'goal' => 'General fitness',
        ]);

        Auth::login($user);
        request()->session()->regenerate();

        return redirect('/dashboard');
    }
};
?>

<x-layouts.app>
    <div class="mx-auto max-w-lg rounded-2xl border border-slate-200 bg-white p-8 shadow-xl">
        <div class="mb-8 text-center">
            <i class="fa-solid fa-user-plus mb-4 text-4xl text-rose-500"></i>
            <h1 class="text-3xl font-bold">Create Account</h1>
        </div>

        <form wire:submit="register" class="space-y-5">
            <div>
                <label class="mb-2 block text-sm font-semibold">Name</label>
                <input wire:model="name" class="w-full rounded-lg border border-slate-300 px-4 py-3">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Email</label>
                <input type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-4 py-3">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Fitness goal</label>
                <input wire:model="fitness_goal" class="w-full rounded-lg border border-slate-300 px-4 py-3" placeholder="Build muscle, lose fat...">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Password</label>
                <input type="password" wire:model="password" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label class="mb-2 block text-sm font-semibold">Confirm password</label>
                <input type="password" wire:model="password_confirmation" class="w-full rounded-lg border border-slate-300 px-4 py-3">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full rounded-lg bg-rose-500 py-3 font-bold text-white">Create account</button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Already registered? <a href="{{ route('login') }}" class="font-bold text-rose-500">Login</a>
        </p>
    </div>
</x-layouts.app>