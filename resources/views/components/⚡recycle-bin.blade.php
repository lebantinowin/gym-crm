<?php

use App\Models\PosItem;
use App\Models\User;
use Livewire\Component;

new class extends Component
{
    public function restoreMember(int $id): void
    {
        User::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Member restored successfully.');
    }

    public function restoreItem(int $id): void
    {
        PosItem::withTrashed()->findOrFail($id)->restore();
        session()->flash('success', 'Product or service restored successfully.');
    }

    public function with(): array
    {
        return [
            'deletedMembers' => User::onlyTrashed()->where('role', 'user')->latest('deleted_at')->get(),
            'deletedItems' => PosItem::onlyTrashed()->latest('deleted_at')->get(),
        ];
    }
};
?>

<x-layouts.app>
    <div>
        <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">Recycle Bin</h1><p class="mt-1 text-sm text-slate-500">Restore deleted members and POS items.</p></div>
        @if(session('success'))<div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="mb-5 font-bold">Deleted members</h2>
                @forelse($deletedMembers as $member)
                    <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-100 p-4"><div><p class="font-semibold">{{ $member->name }}</p><p class="text-xs text-slate-500">{{ $member->email }}</p></div><button type="button" wire:click="restoreMember({{ $member->id }})" class="rounded-lg border border-emerald-200 px-3 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-50"><i class="fa-solid fa-rotate-left mr-1"></i>Restore</button></div>
                @empty
                    <p class="rounded-lg border border-dashed p-8 text-center text-sm text-slate-400">No deleted members.</p>
                @endforelse
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="mb-5 font-bold">Deleted products & services</h2>
                @forelse($deletedItems as $item)
                    <div class="mb-3 flex items-center justify-between rounded-lg border border-slate-100 p-4"><div class="flex items-center gap-3"><div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><i class="fa-solid {{ $item->icon }}"></i></div><div><p class="font-semibold">{{ $item->name }}</p><p class="text-xs text-slate-500">{{ number_format($item->price, 2) }}</p></div></div><button type="button" wire:click="restoreItem({{ $item->id }})" class="rounded-lg border border-emerald-200 px-3 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-50"><i class="fa-solid fa-rotate-left mr-1"></i>Restore</button></div>
                @empty
                    <p class="rounded-lg border border-dashed p-8 text-center text-sm text-slate-400">No deleted products or services.</p>
                @endforelse
            </section>
        </div>
    </div>
</x-layouts.app>
