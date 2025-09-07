<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex items-end gap-3">
            <x-filament::input.wrapper>
                <x-filament::input type="number" min="1" wire:model.live="cantidad"
                    placeholder="Cantidad de impares (10)" />
            </x-filament::input.wrapper>
            <x-filament::button wire:click="calcular">Calcular</x-filament::button>
        </div>
        @if (!is_null($this->resultado))
            <x-filament::section>
                <x-slot name="heading">Resultado</x-slot>
                <div>Producto = <strong>{{ $this->resultado }}</strong></div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
