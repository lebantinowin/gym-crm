<?php

use App\Models\Chat;
use Livewire\Component;

new class extends Component
{
    public string $message = '';

    public function send(): void
    {
        $this->validate(['message' => 'required|string|max:2000']);
        Chat::create(['user_id' => auth()->id(), 'message' => $this->message, 'is_ai' => false]);

        $text = strtolower($this->message);
        $reply = str_contains($text, 'workout')
            ? 'Choose one small win today: 20 minutes of focused training beats waiting for the perfect plan.'
            : 'I am your Warzone coach. Be consistent, train safely, recover well, and track every session.';

        Chat::create(['user_id' => auth()->id(), 'message' => $reply, 'is_ai' => true]);
        $this->reset('message');
    }

    public function with(): array
    {
        return ['messages' => Chat::where('user_id', auth()->id())->latest('id')->take(50)->get()->reverse()];
    }
};
?>

<x-layouts.app>
    <h1 class="mb-8 text-3xl font-bold">AI Coach</h1>
    <section class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="mb-5 max-h-125 space-y-3 overflow-y-auto">
            @foreach($messages as $chat)
                <div class="max-w-xl rounded-xl px-4 py-3 {{ $chat->is_ai ? 'bg-slate-900 text-white' : 'ml-auto bg-rose-500 text-white' }}">
                    {{ $chat->message }}
                </div>
            @endforeach
        </div>
        <form wire:submit="send" class="flex gap-3">
            <input wire:model="message" class="flex-1 rounded-lg border px-4 py-3" placeholder="Ask your coach...">
            <button class="rounded-lg bg-rose-500 px-6 font-bold text-white">Send</button>
        </form>
    </section>
</x-layouts.app>