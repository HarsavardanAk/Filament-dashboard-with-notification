@php
    $notifications = $this->getNotifications();
    $unreadCount = $this->getUnreadCount();
@endphp

<div 
    x-data="{ open: false }"
    @click.outside="open = false"
    class="relative"
>
    <!-- Notification Bell -->
    <button 
        @click="open = !open"
        class="relative p-1 text-gray-400 hover:text-primary-500 transition-colors"
    >
        <x-heroicon-o-bell class="h-6 w-6" />
        
        @if($unreadCount > 0)
            <span class="absolute top-0 right-0 h-4 w-4 bg-danger-500 rounded-full text-xs text-danger-600 flex items-center justify-center">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <div 
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 mt-2 w-72 bg-white rounded-md shadow-lg overflow-hidden z-50 border border-gray-200"
    >
        <div class="py-1">
            <!-- Header -->
            <div class="px-4 py-2 border-b flex justify-between items-center bg-gray-50">
                <h3 class="text-sm font-medium text-gray-900">Notifications</h3>
                @if(!$notifications->isEmpty())
                    <button 
                        wire:click="clearAll"
                        class="text-xs text-danger-600 hover:text-danger-800"
                    >
                        Clear All
                    </button>
                @endif
            </div>

            <!-- Empty State -->
            @if($notifications->isEmpty())
                <div class="px-4 py-3 text-sm text-gray-500">
                    No notifications
                </div>
            @else
                <!-- Notification List -->
                @foreach($notifications as $notification)
                    <div class="flex items-start px-4 py-3 text-sm text-gray-700 hover:bg-gray-100 border-b last:border-b-0">
                        @isset($notification->data['icon'])
                            <div class="flex-shrink-0 mt-0.5">
                                <x-dynamic-component 
                                    :component="$notification->data['icon']" 
                                    class="h-5 w-5 text-gray-400"
                                />
                            </div>
                        @endisset
                        <div class="ml-3 w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                {{ $notification->data['message'] ?? 'New notification' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- Clear single -->
                        <button 
                            wire:click="clearNotification('{{ $notification->id }}')" 
                            class="ml-2 text-xs text-danger-500 hover:text-danger-700"
                        >
                            Clear
                        </button>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
