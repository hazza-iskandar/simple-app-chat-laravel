<div>
    <div class="flex flex-col h-screen bg-gray-100">
        {{-- Header --}}
        <div class="p-4 bg-white border-b flex items-center gap-3">
            <img src="https://i.pravatar.cc/40?img=3" class="w-10 h-10 rounded-full">
            <div>
                <h2 class="font-semibold">{{ $user->name }}</h2>
                {{-- <p class="text-xs text-gray-500">online</p> --}}
            </div>
        </div>

        {{-- Chat Messages --}}
        <div class="flex-1 overflow-y-auto p-4 space-y-4" wire:poll>
            @foreach ($messages as $message)
                <div class="flex gap-2 {{ $message->from_user_id == auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="bg-blue-500 text-white px-4 py-2 rounded-2xl shadow max-w-xs">
                        <h1 class="text-[12px] font-semibold">{{ $message->fromUser->name }}</h1>
                        <p class="text-md">{{ $message->message }}</p>
                        <span class="text-xs text-white-500">{{ $message->created_at->diffForHumans() }}</span>

                    </div>
                </div>
            @endforeach
        </div>

        {{-- Input Form --}}
        <form class="p-3 bg-white border-t flex items-center gap-2" wire:submit="send">
            <textarea rows="1" placeholder="Type a message..."
                class="flex-1 resize-none px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                wire:model="message"></textarea>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                Send
            </button>
        </form>
    </div>
</div>
