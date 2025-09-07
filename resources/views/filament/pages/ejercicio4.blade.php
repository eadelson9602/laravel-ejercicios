<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex items-end gap-3">
            <x-filament::input.wrapper>
                <x-filament::input type="number" min="0" wire:model.live="n" placeholder="Número" />
            </x-filament::input.wrapper>
            <x-filament::button wire:click="calcular">Calcular</x-filament::button>
        </div>
        @if ($this->error)
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">{{ $this->error }}</p>
                    </div>
                </div>
            </div>
        @endif
        @if (!is_null($this->resultado))
            <x-filament::section>
                <x-slot name="heading">Resultado</x-slot>
                <div>Factorial = <strong>{{ $this->resultado }}</strong></div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
