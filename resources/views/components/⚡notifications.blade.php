<?php

use App\Models\Notification;
use Livewire\Component;

new class extends Component
{
    public function markAllRead(): void
    {
        Notification::where('user_id', auth()->id())->update(['is_read' => 1]);
    }

    public function with(): array
    {
        return ['notifications' => Notification::where('user_id', auth()->id())->latest('created_at')->get()];
    }
};
?>

<x-layouts.app>
    <div class="mb-8 flex items-center justify-between"><h1 class="text-3xl font-bold">Notifications</h1><button wire:click="markAllRead" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-bold text-white">Mark all read</button></div>
    <section class="rounded-2xl bg-white p-6 shadow-sm">
        @forelse($notifications as $notification)
            <div class="mb-3 rounded-xl border p-4 {{ $notification->is_read ? '' : 'border-rose-200 bg-rose-50/40' }}">
                <p class="font-bold">{{ $notification->title }}</p><p class="mt-1 text-sm text-slate-600">{{ $notification->message }}</p>
            </div>
        @empty
            <p class="rounded-xl border border-dashed p-8 text-center text-slate-400">No notifications.</p>
        @endforelse
    </section>
</x-layouts.app>