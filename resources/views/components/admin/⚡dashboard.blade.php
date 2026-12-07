<?php

use App\Models\User;
use App\Models\Workout;
use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        return [
            'memberCount' => User::where('role', 'user')->count(),
            'workoutCount' => Workout::count(),
            'users' => User::latest('id')->take(8)->get(),
            'workouts' => Workout::with('user')->latest('date')->take(8)->get(),
        ];
    }
};
?>

<x-layouts.app>
    <div class="mb-6 flex items-end justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Gym operations and system overview.</p>
        </div>
        <a href="{{ route('admin.settings') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">
            <i class="fa-solid fa-sliders mr-2"></i>Site administration
        </a>
    </div>

    <div class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Registered members</p>
            <p class="mt-2 text-3xl font-bold">{{ $memberCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Logged workouts</p>
            <p class="mt-2 text-3xl font-bold">{{ $workoutCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">System status</p>
            <p class="mt-2 text-lg font-bold text-emerald-700">Operational</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-5 font-bold">Recent members</h2>
            @foreach($users as $user)
                <div class="mb-3 flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <p class="font-semibold">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ ucfirst($user->role) }}</span>
                </div>
            @endforeach
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-5 font-bold">Recent workouts</h2>
            @foreach($workouts as $workout)
                <div class="mb-3 border-b border-slate-100 pb-3">
                    <p class="font-semibold">{{ $workout->user?->name }} · {{ $workout->type }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $workout->date->format('M d') }} · {{ $workout->duration }} min</p>
                </div>
            @endforeach
        </section>
    </div>
</x-layouts.app>