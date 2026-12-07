<?php

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        $members = User::query()
            ->where('role', 'user')
            ->where(function ($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })
            ->latest('id')
            ->paginate(10);

        return ['members' => $members];
    }
};
?>

<x-layouts.app>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div><h1 class="text-2xl font-bold text-slate-900">Members</h1><p class="mt-1 text-sm text-slate-500">Manage customer profiles and membership records.</p></div>
        @if(auth()->user()->isAdmin())<button class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white">Add member</button>@endif
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="border-b border-slate-200 p-4"><div class="relative max-w-md"><i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i><input wire:model.live.debounce.300ms="search" placeholder="Search name or email" class="w-full rounded-lg border border-slate-300 py-2.5 pl-9 pr-3 text-sm"></div></div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Member</th><th class="px-5 py-3">Fitness goal</th><th class="px-5 py-3">Weight</th><th class="px-5 py-3">Last login</th><th class="px-5 py-3">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($members as $member)
                        <tr class="hover:bg-slate-50"><td class="px-5 py-4"><p class="font-semibold text-slate-900">{{ $member->name }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $member->email }}</p></td><td class="px-5 py-4">{{ $member->fitness_goal ?: $member->goal ?: 'General fitness' }}</td><td class="px-5 py-4">{{ $member->weight ? $member->weight.' kg' : '—' }}</td><td class="px-5 py-4 text-slate-500">{{ $member->last_login ? $member->last_login->diffForHumans() : 'Never' }}</td><td class="px-5 py-4"><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">Active</span></td></tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-slate-400">No members found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 p-4">{{ $members->links() }}</div>
    </section>
</x-layouts.app>