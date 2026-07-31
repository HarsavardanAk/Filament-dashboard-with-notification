<x-filament-panels::page.simple>
    <x-filament-panels::form wire:submit="authenticate">
        {{ $this->form }}

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-panels::form>

    <x-slot name="footer">
        <div class="text-center text-sm text-gray-500 dark:text-gray-400">
            @if ($this->hasRegistration())
                <a href="{{ route('filament.user.auth.register') }}" class="text-primary-600 hover:text-primary-500">
                    {{ __('filament-panels::pages/auth/login.actions.register.label') }}
                </a>
            @endif
        </div>
    </x-slot>
</x-filament-panels::page.simple>