<?php

use App\Models\Sale;
use App\Models\SystemSetting;
use Livewire\Component;

new class extends Component
{
    public function with(): array
    {
        $currency = SystemSetting::getValue('currency', 'PHP');
        $today = now()->startOfDay();

        $salesToday = Sale::where('created_at', '>=', $today)->sum('subtotal');
        $salesThisMonth = Sale::where('created_at', '>=', now()->startOfMonth())->sum('subtotal');
        $totalSales = Sale::sum('subtotal');
        $transactionCount = Sale::count();

        $dailySales = collect();
        for ($offset = 6; $offset >= 0; $offset--) {
            $date = now()->subDays($offset);
            $dailySales->push([
                'label' => $date->format('M d'),
                'value' => (float) Sale::whereDate('created_at', $date->toDateString())->sum('subtotal'),
            ]);
        }

        $maxDailySales = max(1, (float) $dailySales->max('value'));

        return [
            'currency' => $currency,
            'salesToday' => $salesToday,
            'salesThisMonth' => $salesThisMonth,
            'totalSales' => $totalSales,
            'transactionCount' => $transactionCount,
            'dailySales' => $dailySales,
            'maxDailySales' => $maxDailySales,
            'recentSales' => Sale::latest()->take(10)->get(),
        ];
    }
};
?>

<x-layouts.app>
    <div>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Gym Sales Reports</h1>
            <p class="mt-1 text-sm text-slate-500">Sales performance and recent POS transactions.</p>
        </div>

        <div class="mb-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Sales today</p><p class="mt-2 text-2xl font-bold">{{ $currency }} {{ number_format($salesToday, 2) }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Sales this month</p><p class="mt-2 text-2xl font-bold">{{ $currency }} {{ number_format($salesThisMonth, 2) }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Total sales</p><p class="mt-2 text-2xl font-bold">{{ $currency }} {{ number_format($totalSales, 2) }}</p></div>
            <div class="rounded-xl border border-slate-200 bg-white p-5"><p class="text-sm text-slate-500">Transactions</p><p class="mt-2 text-2xl font-bold">{{ $transactionCount }}</p></div>
        </div>

        <section class="mb-6 rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-5 flex items-center justify-between"><h2 class="font-bold">Sales analytics</h2><span class="text-xs text-slate-500">Last 7 days</span></div>
            @php
                $graphWidth = 700;
                $graphHeight = 180;
                $graphBottom = 150;
                $graphTop = 20;
                $graphMax = max(1, (float) $dailySales->max('value'));
                $graphPoints = [];
                foreach ($dailySales->values() as $index => $day) {
                    $x = 20 + (($graphWidth - 40) / max(1, count($dailySales) - 1)) * $index;
                    $y = $graphBottom - (($day['value'] / $graphMax) * ($graphBottom - $graphTop));
                    $graphPoints[] = round($x, 2).','.round($y, 2);
                }
                $polylinePoints = implode(' ', $graphPoints);
            @endphp
            <div class="overflow-x-auto">
                <svg viewBox="0 0 {{ $graphWidth }} {{ $graphHeight }}" class="h-48 min-w-175 w-full" role="img" aria-label="Sales for the last 7 days">
                    @for($grid = 0; $grid <= 4; $grid++)
                        @php $gridY = $graphTop + (($graphBottom - $graphTop) / 4) * $grid; @endphp
                        <line x1="20" y1="{{ $gridY }}" x2="680" y2="{{ $gridY }}" stroke="#e2e8f0" stroke-width="1" />
                    @endfor
                    <polyline points="{{ $polylinePoints }}" fill="none" stroke="#1d4ed8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    @foreach($dailySales->values() as $index => $day)
                        @php
                            $x = 20 + (($graphWidth - 40) / max(1, count($dailySales) - 1)) * $index;
                            $y = $graphBottom - (($day['value'] / $graphMax) * ($graphBottom - $graphTop));
                        @endphp
                        <g class="cursor-pointer">
                            <circle cx="{{ $x }}" cy="{{ $y }}" r="5" fill="#ffffff" stroke="#1d4ed8" stroke-width="3" />
                            <title>{{ $day['label'] }}: {{ $currency }} {{ number_format($day['value'], 2) }}</title>
                        </g>
                        <text x="{{ $x }}" y="172" text-anchor="middle" font-size="11" fill="#94a3b8">{{ $day['label'] }}</text>
                    @endforeach
                </svg>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-5 font-bold">Recent sales</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b text-xs uppercase text-slate-500"><tr><th class="pb-3">Transaction</th><th class="pb-3">Items</th><th class="pb-3">Payment</th><th class="pb-3">Date</th><th class="pb-3 text-right">Amount</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse($recentSales as $sale)
                            <tr>
                                <td class="py-3 font-semibold">#{{ str_pad((string) $sale->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="max-w-xs py-3"><span class="line-clamp-2 text-slate-600">{{ $sale->description }}</span></td>
                                <td class="py-3 text-slate-500">{{ $sale->payment_method }}</td>
                                <td class="py-3 text-slate-500">{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                                <td class="py-3 text-right font-bold">{{ $sale->currency }} {{ number_format($sale->subtotal, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-10 text-center text-slate-400">No sales transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>