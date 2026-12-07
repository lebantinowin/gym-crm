<?php

use App\Models\Attendance;
use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        $records = Attendance::where('user_id', auth()->id())->latest('date')->take(30)->get();
        $total = $records->count();
        $present = $records->where('attended', 1)->count();

        return ['records' => $records, 'rate' => $total ? round($present / $total * 100, 1) : 0];
    }
};
?>

<x-layouts.app>
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Attendance</h1>
        <p class="mt-2 text-slate-500">Current attendance rate: <strong>{{ $rate }}%</strong></p>
    </div>

    <section class="rounded-2xl bg-white p-6 shadow-sm">
        @forelse($records as $record)
            <div class="mb-3 flex items-center justify-between rounded-xl border p-4">
                <span class="font-semibold">{{ $record->date->format('M d, Y') }}</span>
                <span class="rounded-full px-3 py-1 text-sm font-bold {{ $record->attended == 1 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ $record->attended == 1 ? 'Present' : 'Missed' }}
                </span>
            </div>
        @empty
            <p class="rounded-xl border border-dashed p-8 text-center text-slate-400">No attendance records yet.</p>
        @endforelse
    </section>
</x-layouts.app>