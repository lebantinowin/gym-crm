<?php

use Illuminate\Support\Facades\Hash;
use Livewire\Component;

new class extends Component
{
    public string $name = '';
    public string $fitness_goal = '';
    public string $coach_style = 'balanced';
    public string $password = '';

    public function mount(): void
    {
        $this->name = auth()->user()->name;
        $this->fitness_goal = auth()->user()->fitness_goal ?: '';
        $this->coach_style = auth()->user()->coach_style ?: 'balanced';
    }

    public function saveProfile(): void
    {
        $data = $this->validate(['name' => 'required|max:100', 'fitness_goal' => 'nullable|max:255', 'coach_style' => 'required|in:gentle,balanced,hardcore']);
        auth()->user()->update($data);
        session()->flash('success', 'Profile updated.');
    }

    public function updatePassword(): void
    {
        $this->validate(['password' => 'required|min:8']);
        auth()->user()->update(['password' => Hash::make($this->password)]);
        $this->reset('password');
        session()->flash('success', 'Password updated.');
    }
};
?>

<x-layouts.app>
    <h1 class="mb-8 text-3xl font-bold">Profile</h1>
    @if(session('success'))<div class="mb-6 rounded-lg bg-emerald-50 p-4 font-semibold text-emerald-700">{{ session('success') }}</div>@endif

    <div class="grid gap-8 lg:grid-cols-2">
        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-xl font-bold">Personal details</h2>
            <form wire:submit="saveProfile" class="space-y-4">
                <input wire:model="name" class="w-full rounded-lg border px-3 py-3">
                <input wire:model="fitness_goal" class="w-full rounded-lg border px-3 py-3" placeholder="Fitness goal">
                <select wire:model="coach_style" class="w-full rounded-lg border px-3 py-3"><option>gentle</option><option>balanced</option><option>hardcore</option></select>
                <button class="w-full rounded-lg bg-rose-500 py-3 font-bold text-white">Save profile</button>
            </form>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-xl font-bold">Change password</h2>
            <form wire:submit="updatePassword" class="space-y-4">
                <input type="password" wire:model="password" class="w-full rounded-lg border px-3 py-3" placeholder="New password">
                <button class="w-full rounded-lg bg-slate-900 py-3 font-bold text-white">Update password</button>
            </form>
        </section>
    </div>
</x-layouts.app>