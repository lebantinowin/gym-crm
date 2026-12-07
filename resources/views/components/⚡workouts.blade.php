<?php

use App\Models\Attendance;
use App\Models\Workout;
use Livewire\Component;

new class extends Component
{
    public string $type = 'Full Body';
    public int $duration = 60;
    public int $calories_burned = 400;
    public string $mood = '😁';
    public string $notes = '';

    public function logWorkout(): void
    {
        $data = $this->validate([
            'type' => 'required|string|max:50',
            'duration' => 'required|integer|min:1|max:1440',
            'calories_burned' => 'required|integer|min:0',
            'mood' => 'required|string|max:10',
            'notes' => 'nullable|string|max:2000',
        ]);

        $data['user_id'] = auth()->id();
        $data['date'] = now()->toDateString();
        Workout::create($data);

        Attendance::updateOrCreate(
            ['user_id' => auth()->id(), 'date' => now()->toDateString()],
            ['attended' => 1]
        );

        $this->reset(['notes']);
        session()->flash('success', 'Workout logged successfully!');
    }

    public function with(): array
    {
        return ['workouts' => Workout::where('user_id', auth()->id())->latest('date')->get()];
    }
};
?>

<x-layouts.app>
    <div class="mb-8 flex items-end justify-between">
        <div>
            <h1 class="text-3xl font-bold">Workouts</h1>
            <p class="mt-2 text-slate-500">Log sessions and track your training history.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-emerald-50 p-4 font-semibold text-emerald-700">{{ session('success') }}</div>
    @endif

    <div class="grid gap-8 lg:grid-cols-3">
        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-xl font-bold">Log a session</h2>
            <form wire:submit="logWorkout" class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-semibold">Workout type</label>
                    <input wire:model="type" class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Duration (minutes)</label>
                    <input type="number" wire:model="duration" class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Calories burned</label>
                    <input type="number" wire:model="calories_burned" class="w-full rounded-lg border px-3 py-2">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Mood</label>
                    <select wire:model="mood" class="w-full rounded-lg border px-3 py-2">
                        <option>😁</option><option>😊</option><option>😐</option><option>😠</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold">Notes</label>
                    <textarea wire:model="notes" class="w-full rounded-lg border px-3 py-2"></textarea>
                </div>
                <button class="w-full rounded-lg bg-rose-500 py-3 font-bold text-white">Log workout</button>
            </form>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="mb-5 text-xl font-bold">Training history</h2>
            @forelse($workouts as $workout)
                <div class="mb-3 flex items-center justify-between rounded-xl border p-4">
                    <div>
                        <p class="font-bold">{{ $workout->type }} <span class="ml-1">{{ $workout->mood }}</span></p>
                        <p class="text-sm text-slate-500">{{ $workout->date->format('M d, Y') }} · {{ $workout->duration }} min</p>
                        @if($workout->notes)<p class="mt-1 text-sm">{{ $workout->notes }}</p>@endif
                    </div>
                    <strong class="text-rose-500">{{ $workout->calories_burned ?: 0 }} kcal</strong>
                </div>
            @empty
                <p class="rounded-xl border border-dashed p-8 text-center text-slate-400">No workouts logged yet.</p>
            @endforelse
        </section>
    </div>
</x-layouts.app>