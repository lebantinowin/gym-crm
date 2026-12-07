<?php

use App\Models\MoodCheckin;
use Livewire\Component;

new class extends Component
{
    public string $mood = '😊';
    public string $notes = '';

    public function addEntry(): void
    {
        $this->validate(['mood' => 'required|max:10', 'notes' => 'nullable|max:2000']);
        MoodCheckin::updateOrCreate(
            ['user_id' => auth()->id(), 'date' => now()->toDateString()],
            ['mood' => $this->mood, 'notes' => $this->notes]
        );
        $this->reset(['notes']);
    }

    public function deleteEntry(int $id): void
    {
        MoodCheckin::where('id', $id)->where('user_id', auth()->id())->delete();
    }

    public function with(): array
    {
        return ['entries' => MoodCheckin::where('user_id', auth()->id())->latest('date')->get()];
    }
};
?>

<x-layouts.app>
    <h1 class="mb-8 text-3xl font-bold">Mood Journal</h1>

    <div class="grid gap-8 lg:grid-cols-3">
        <section class="rounded-2xl bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-xl font-bold">Quick reflection</h2>
            <form wire:submit="addEntry" class="space-y-4">
                <select wire:model="mood" class="w-full rounded-lg border px-3 py-2">
                    <option>😁</option><option>😊</option><option>😐</option><option>😠</option>
                </select>
                <textarea wire:model="notes" class="w-full rounded-lg border px-3 py-3" placeholder="How do you feel?"></textarea>
                <button class="w-full rounded-lg bg-rose-500 py-3 font-bold text-white">Add entry</button>
            </form>
        </section>

        <section class="rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">
            @forelse($entries as $entry)
                <div class="mb-3 flex items-start justify-between rounded-xl border p-4">
                    <div><p class="text-2xl">{{ $entry->mood }}</p><p class="text-xs text-slate-500">{{ $entry->date->format('M d, Y') }}</p>@if($entry->notes)<p class="mt-2">{{ $entry->notes }}</p>@endif</div>
                    <button wire:click="deleteEntry({{ $entry->id }})" class="text-sm font-bold text-red-500">Delete</button>
                </div>
            @empty
                <p class="rounded-xl border border-dashed p-8 text-center text-slate-400">No entries yet.</p>
            @endforelse
        </section>
    </div>
</x-layouts.app>