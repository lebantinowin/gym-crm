<?php

use App\Models\Attendance;
use App\Models\User;
use App\Models\Workout;
use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        $user = auth()->user();
        $workouts = $user->workouts()->latest('date')->take(7)->get();
        $attendanceTotal = $user->attendances()->count();
        $attendancePresent = $user->attendances()->where('attended', 1)->count();

        return [
            'user' => $user,
            'workouts' => $workouts,
            'attendanceRate' => $attendanceTotal ? round($attendancePresent / $attendanceTotal * 100, 1) : 0,
            'memberCount' => User::where('role', 'user')->count(),
            'systemWorkoutCount' => Workout::count(),
            'todayAttendance' => Attendance::where('date', now()->toDateString())->where('attended', 1)->count(),
        ];
    }
};
?>

<x-layouts.app>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Operations Dashboard</h1>
        <p class="mt-1 text-sm text-slate-500">Overview of members, attendance, and training activity.</p>
    </div>

    <div class="mb-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                <i class="fa-solid fa-users"></i>
            </div>
            <p class="text-sm text-slate-500">Members</p>
            <p class="mt-1 text-2xl font-bold">{{ $memberCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <p class="text-sm text-slate-500">Today's attendance</p>
            <p class="mt-1 text-2xl font-bold">{{ $todayAttendance }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                <i class="fa-solid fa-dumbbell"></i>
            </div>
            <p class="text-sm text-slate-500">Training sessions</p>
            <p class="mt-1 text-2xl font-bold">{{ $systemWorkoutCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <p class="text-sm text-slate-500">Your attendance rate</p>
            <p class="mt-1 text-2xl font-bold">{{ $attendanceRate }}%</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <section class="rounded-xl border border-slate-200 bg-white p-5 xl:col-span-2">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="font-bold">Recent training</h2>
                <a href="{{ route('workouts') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-900">View all</a>
            </div>
            @forelse($workouts as $workout)
                <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-100 p-4">
                    <div>
                        <p class="font-semibold">{{ $workout->type }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $workout->date->format('M d, Y') }} · {{ $workout->duration }} min</p>
                    </div>
                    <span class="text-sm font-bold text-slate-600">{{ $workout->calories_burned ?: 0 }} kcal</span>
                </div>
            @empty
                <p class="rounded-lg border border-dashed p-10 text-center text-sm text-slate-400">No training records.</p>
            @endforelse
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-5 font-bold">Quick actions</h2>
            <div class="space-y-3">
                <a href="{{ route('members') }}" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">
                    <i class="fa-solid fa-user-plus w-5 text-slate-500"></i>Manage members
                </a>
                <a href="{{ route('pos') }}" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">
                    <i class="fa-solid fa-cash-register w-5 text-slate-500"></i>Open POS
                </a>
                <a href="{{ route('attendance') }}" class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 text-sm font-semibold hover:bg-slate-50">
                    <i class="fa-solid fa-calendar-check w-5 text-slate-500"></i>Record attendance
                </a>
            </div>
        </section>
    </div>
</x-layouts.app>