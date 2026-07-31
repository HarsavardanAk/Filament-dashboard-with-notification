<div class="relative" x-data="{ open: @entangle('open') }">
    <!-- Bell Button -->
    <button @click="open = !open" class="relative focus:outline-none">
        <x-heroicon-o-bell class="w-6 h-6 text-gray-600 dark:text-gray-300" />
        @if($this->unreadCount > 0)
            <span class="absolute -top-1 -right-1 w-4 h-4 text-xs font-bold text-danger-600 bg-red-600 rounded-full flex items-center justify-center">
                {{ $this->unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div x-show="open" @click.outside="open = false"
         class="absolute right-0 mt-2 w-64 bg-white dark:bg-gray-800 shadow-lg rounded-lg z-50">
        <div class="p-2 border-b">
            <span class="font-semibold">Notifications</span>
            @if($this->notifications->count() > 0)
                <button wire:click="clearAll" class="text-xs text-red-600 float-right">Clear All</button>
            @endif
        </div>

        <ul class="max-h-60 overflow-y-auto">
            @forelse($this->notifications as $note)
                <li class="p-2 border-b text-sm flex justify-between">
                    <span>{{ $note->data['message'] ?? 'New Notification' }}</span>
                    <button wire:click="clearNotification('{{ $note->id }}')" class="text-xs text-gray-500">x</button>
                </li>
            @empty
                <li class="p-2 text-sm text-gray-500">No notifications</li>
            @endforelse
        </ul>
    </div>
</div>
