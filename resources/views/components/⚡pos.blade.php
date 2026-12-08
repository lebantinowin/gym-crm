<?php

use App\Models\SystemSetting;
use App\Models\Sale;
use Livewire\Component;

new class extends Component
{
    public array $cart = [];

    public array $products = [];

    public function mount(): void
    {
        $this->products = [
            ['id' => 1, 'name' => 'Monthly Membership', 'price' => 1500, 'icon' => 'fa-id-card'],
            ['id' => 2, 'name' => 'Quarterly Membership', 'price' => 4200, 'icon' => 'fa-calendar-days'],
            ['id' => 3, 'name' => 'Personal Training', 'price' => 800, 'icon' => 'fa-person-running'],
            ['id' => 4, 'name' => 'Gym T-Shirt', 'price' => 650, 'icon' => 'fa-shirt'],
            ['id' => 5, 'name' => 'Protein Shake', 'price' => 180, 'icon' => 'fa-bottle-water'],
            ['id' => 6, 'name' => 'Day Pass', 'price' => 250, 'icon' => 'fa-ticket'],
        ];
    }

    public function addItem(int $id): void
    {
        $product = collect($this->products)->firstWhere('id', $id);
        if (!is_array($product)) return;

        foreach ($this->cart as &$item) {
            if ($item['id'] === $id) {
                $item['quantity']++;
                return;
            }
        }

        $this->cart[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'icon' => $product['icon'],
            'quantity' => 1,
        ];
    }

    public function removeItem(int $index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function decrement(int $index): void
    {
        if (($this->cart[$index]['quantity'] ?? 1) <= 1) {
            $this->removeItem($index);
        } else {
            $this->cart[$index]['quantity']--;
        }
    }

    public function checkout(): void
    {
        if (empty($this->cart)) return;

        $currency = SystemSetting::getValue('currency', 'PHP');
        $subtotal = collect($this->cart)->sum(fn ($item) => $item['price'] * $item['quantity']);

        Sale::create([
            'user_id' => auth()->id(),
            'description' => collect($this->cart)->pluck('name')->join(', '),
            'items' => $this->cart,
            'subtotal' => $subtotal,
            'currency' => $currency,
            'payment_method' => 'Cash',
        ]);

        $this->cart = [];
        session()->flash('success', 'Sale completed successfully.');
    }

    public function with(): array
    {
        $subtotal = collect($this->cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        return ['subtotal' => $subtotal, 'currency' => SystemSetting::getValue('currency', 'PHP')];
    }
};
?>

<x-layouts.app>
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">POS / Billing</h1><p class="mt-1 text-sm text-slate-500">Create sales transactions and process gym payments.</p></div>

    @if(session('success'))<div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif

    <div class="grid gap-6 xl:grid-cols-[1fr_380px]">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-5 flex items-center justify-between"><h2 class="font-bold">Products & Services</h2><span class="text-xs text-slate-400">{{ count($products) }} items</span></div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($products as $product)
                    <button wire:click="addItem({{ $product['id'] }})" class="rounded-xl border border-slate-200 p-4 text-left transition hover:border-slate-400 hover:shadow-sm">
                        <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><i class="fa-solid {{ $product['icon'] }}"></i></div>
                        <p class="text-sm font-semibold text-slate-900">{{ $product['name'] }}</p>
                        <p class="mt-1 text-sm font-bold text-slate-600">{{ $currency }} {{ number_format($product['price'], 2) }}</p>
                    </button>
                @endforeach
            </div>
        </section>

        <aside class="h-fit rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-5 font-bold">Current transaction</h2>
            <div class="min-h-48 space-y-3">
                @forelse($cart as $index => $item)
                    <div class="flex items-center justify-between rounded-lg border border-slate-100 p-3">
                        <div class="min-w-0"><p class="truncate text-sm font-semibold">{{ $item['name'] }}</p><p class="text-xs text-slate-500">{{ $currency }} {{ number_format($item['price'], 2) }}</p></div>
                        <div class="flex items-center gap-2"><button wire:click="decrement({{ $index }})" class="flex h-7 w-7 items-center justify-center rounded border text-sm">−</button><span class="w-5 text-center text-sm font-bold">{{ $item['quantity'] }}</span><button wire:click="addItem({{ $item['id'] }})" class="flex h-7 w-7 items-center justify-center rounded border text-sm">+</button><button wire:click="removeItem({{ $index }})" class="ml-1 text-slate-400 hover:text-red-600"><i class="fa-solid fa-trash-can text-xs"></i></button></div>
                    </div>
                @empty
                    <p class="rounded-lg border border-dashed p-8 text-center text-sm text-slate-400">No items added.</p>
                @endforelse
            </div>
            <div class="mt-5 border-t border-slate-200 pt-4"><div class="mb-4 flex justify-between"><span class="text-sm text-slate-500">Total</span><strong class="text-xl">{{ $currency }} {{ number_format($subtotal, 2) }}</strong></div><button wire:click="checkout" @disabled(empty($cart)) class="w-full rounded-lg bg-slate-900 py-3 text-sm font-bold text-white disabled:cursor-not-allowed disabled:opacity-40">Complete sale</button></div>
        </aside>
    </div>
</x-layouts.app>