<?php

use App\Models\SystemSetting;
use App\Models\Sale;
use App\Models\PosItem;
use Livewire\Component;

new class extends Component
{
    public array $cart = [];

    public bool $showItemModal = false;
    public bool $showDeleteModal = false;
    public ?int $itemId = null;
    public string $itemName = '';
    public string $itemPrice = '';
    public string $itemIcon = 'fa-box';
    public string $deleteItemName = '';

    public function mount(): void
    {
        if (PosItem::count() === 0) {
            foreach ([
                ['Monthly Membership', 1500, 'fa-id-card'],
                ['Quarterly Membership', 4200, 'fa-calendar-days'],
                ['Personal Training', 800, 'fa-person-running'],
                ['Gym T-Shirt', 650, 'fa-shirt'],
                ['Protein Shake', 180, 'fa-bottle-water'],
                ['Day Pass', 250, 'fa-ticket'],
            ] as [$name, $price, $icon]) {
                PosItem::create(['name' => $name, 'price' => $price, 'icon' => $icon]);
            }
        }
    }

    public function addItem(int $id): void
    {
        $product = PosItem::find($id);
        if (!$product) return;

        foreach ($this->cart as &$item) {
            if ($item['id'] === $id) {
                $item['quantity']++;
                return;
            }
        }

        $this->cart[] = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'icon' => $product->icon,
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

    public function openCreateItem(): void
    {
        $this->reset(['itemId', 'itemName', 'itemPrice', 'itemIcon']);
        $this->itemIcon = 'fa-box';
        $this->showItemModal = true;
    }

    public function openEditItem(int $id): void
    {
        $item = PosItem::findOrFail($id);
        $this->itemId = $item->id;
        $this->itemName = $item->name;
        $this->itemPrice = (string) $item->price;
        $this->itemIcon = $item->icon;
        $this->showItemModal = true;
    }

    public function saveItem(): void
    {
        $this->validate([
            'itemName' => 'required|string|max:100',
            'itemPrice' => 'required|numeric|min:0',
            'itemIcon' => 'required|string|max:50',
        ]);

        if ($this->itemId) {
            PosItem::findOrFail($this->itemId)->update([
                'name' => $this->itemName,
                'price' => $this->itemPrice,
                'icon' => $this->itemIcon,
            ]);
            session()->flash('success', 'Product or service updated successfully.');
        } else {
            PosItem::create([
                'name' => $this->itemName,
                'price' => $this->itemPrice,
                'icon' => $this->itemIcon,
            ]);
            session()->flash('success', 'Product or service added successfully.');
        }

        $this->showItemModal = false;
        $this->reset(['itemId', 'itemName', 'itemPrice', 'itemIcon']);
    }

    public function confirmDeleteItem(int $id): void
    {
        $item = PosItem::findOrFail($id);
        $this->itemId = $item->id;
        $this->deleteItemName = $item->name;
        $this->showDeleteModal = true;
    }

    public function deleteItem(): void
    {
        PosItem::findOrFail($this->itemId)->delete();
        $this->showDeleteModal = false;
        $this->reset(['itemId', 'deleteItemName']);
        session()->flash('success', 'Product or service moved to Recycle Bin.');
    }

    public function closeItemModals(): void
    {
        $this->showItemModal = false;
        $this->showDeleteModal = false;
        $this->reset(['itemId', 'itemName', 'itemPrice', 'itemIcon', 'deleteItemName']);
        $this->resetErrorBag();
    }

    public function with(): array
    {
        $subtotal = collect($this->cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
        return [
            'subtotal' => $subtotal,
            'currency' => SystemSetting::getValue('currency', 'PHP'),
            'products' => PosItem::orderBy('name')->get(),
        ];
    }
};
?>

<x-layouts.app>
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">POS / Billing</h1><p class="mt-1 text-sm text-slate-500">Create sales transactions and process gym payments.</p></div>

    @if(session('success'))<div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif

    <div class="grid gap-6 xl:grid-cols-[1fr_380px]">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <div class="mb-5 flex items-center justify-between"><h2 class="font-bold">Products & Services</h2><button type="button" wire:click="openCreateItem" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-bold text-white"><i class="fa-solid fa-plus mr-1"></i>Add item</button></div>
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($products as $product)
                    <div class="rounded-xl border border-slate-200 p-4 transition hover:border-slate-400 hover:shadow-sm">
                        <button type="button" wire:click="addItem({{ $product->id }})" class="w-full text-left">
                            <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-600"><i class="fa-solid {{ $product->icon }}"></i></div>
                            <p class="text-sm font-semibold text-slate-900">{{ $product->name }}</p>
                            <p class="mt-1 text-sm font-bold text-slate-600">{{ $currency }} {{ number_format($product->price, 2) }}</p>
                        </button>
                        <div class="mt-3 flex justify-end gap-1 border-t pt-2">
                            <button type="button" wire:click="openEditItem({{ $product->id }})" class="rounded px-2 py-1 text-xs font-semibold text-blue-600 hover:bg-blue-50"><i class="fa-solid fa-pen mr-1"></i>Edit</button>
                            <button type="button" wire:click="confirmDeleteItem({{ $product->id }})" class="rounded px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50"><i class="fa-solid fa-trash mr-1"></i>Delete</button>
                        </div>
                    </div>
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

    @if($showItemModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
            <div class="w-full max-w-md rounded-xl bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b px-6 py-4"><h2 class="font-bold">{{ $itemId ? 'Edit' : 'Add' }} Product or Service</h2><button type="button" wire:click="closeItemModals" class="text-slate-400"><i class="fa-solid fa-xmark"></i></button></div>
                <form wire:submit="saveItem" class="space-y-4 p-6">
                    <div><label class="mb-2 block text-sm font-semibold">Name</label><input wire:model="itemName" class="w-full rounded-lg border px-3 py-2.5">@error('itemName')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-2 block text-sm font-semibold">Price</label><input type="number" step="0.01" wire:model="itemPrice" class="w-full rounded-lg border px-3 py-2.5">@error('itemPrice')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label class="mb-2 block text-sm font-semibold">Font Awesome icon</label><input wire:model="itemIcon" class="w-full rounded-lg border px-3 py-2.5" placeholder="fa-box"><p class="mt-1 text-xs text-slate-400">Example: fa-id-card, fa-dumbbell, fa-bottle-water</p></div>
                    <div class="flex justify-end gap-2 border-t pt-4"><button type="button" wire:click="closeItemModals" class="rounded-lg border px-4 py-2.5 text-sm font-semibold">Cancel</button><button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-bold text-white">Save</button></div>
                </form>
            </div>
        </div>
    @endif

    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/40 p-4">
            <div class="w-full max-w-sm rounded-xl bg-white p-6 shadow-2xl">
                <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-full bg-red-50 text-red-600"><i class="fa-solid fa-trash"></i></div>
                <h2 class="text-lg font-bold">Move to Recycle Bin?</h2>
                <p class="mt-2 text-sm text-slate-500">“{{ $deleteItemName }}” can be restored later.</p>
                <div class="mt-6 flex justify-end gap-2"><button type="button" wire:click="closeItemModals" class="rounded-lg border px-4 py-2 text-sm font-semibold">Cancel</button><button type="button" wire:click="deleteItem" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white">Delete</button></div>
            </div>
        </div>
    @endif
</x-layouts.app>