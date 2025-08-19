<x-layouts.app :title="__('Chats')">
    {{-- Header --}}
    <div class="p-4 border-b flex justify-between items-center">
        <div class="flex gap-2">
            <i class="fa-solid fa-comments text-lg"></i>
            <h1 class="text-2xl font-bold">Chats</h1>
        </div>
    </div>

    {{-- Search --}}
    <div class="p-3 border-b">
        <input type="text" placeholder="Search chats..."
            class="w-full px-3 py-2 rounded-lg border focus:outline-none focus:ring-2 focus:ring-blue-400">
    </div>

    {{-- Chat List --}}
    <div class="flex-1 overflow-y-auto">
        {{-- Item 1 --}}
        @foreach ($users as $user)
            <a href="{{ route('chat', $user) }}" wire:navigate class="hover:bg-gray-100 cursor-pointer flex items-center gap-3 px-4 py-3 border-b">
                <img src="https://i.pravatar.cc/40?img=3" class="w-10 h-10 rounded-full">
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-center">
                        <h2 class="font-semibold truncate">{{ $user->name }}</h2>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</x-layouts.app>
