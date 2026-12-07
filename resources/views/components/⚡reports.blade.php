<?php

use App\Models\Attendance;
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
            'attendanceCount' => Attendance::where('attended', 1)->count(),
            'recentWorkouts' => Workout::with('user')->latest('date')->take(8)->get(),
        ];
    }
};
?>

<x-layouts.app>
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">Reports</h1><p class="mt-1 text-sm text-slate-500">Operational activity and performance overview.</p></div>

    <div class="mb-6 grid gap-4 md:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Active members</p><p class="mt-2 text-3xl font-bold">{{ $memberCount }}</p></div>
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Training sessions</p><p class="mt-2 text-3xl font-bold">{{ $workoutCount }}</p></div>
        <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Attendance records</p><p class="mt-2 text-3xl font-bold">{{ $attendanceCount }}</p></div>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="mb-5 font-bold">Recent training activity</h2>
        <div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead class="border-b text-xs uppercase text-slate-500"><tr><th class="pb-3">Member</th><th class="pb-3">Session</th><th class="pb-3">Duration</th><th class="pb-3">Date</th></tr></thead><tbody class="divide-y">@forelse($recentWorkouts as $workout)<tr><td class="py-3 font-semibold">{{ $workout->user?->name ?: 'Unknown' }}</td><td class="py-3">{{ $workout->type }}</td><td class="py-3">{{ $workout->duration }} min</td><td class="py-3 text-slate-500">{{ $workout->date->format('M d, Y') }}</td></tr>@empty<tr><td colspan="4" class="py-10 text-center text-slate-400">No training records.</td></tr>@endforelse</tbody></table></div>
    </section>
</x-layouts.app>