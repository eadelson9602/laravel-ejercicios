<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::section>
            <x-slot name="heading">Configurar número objetivo</x-slot>
            <div class="flex items-end gap-3">
                <x-filament::input.wrapper>
                    <x-filament::input type="number" wire:model.live="objetivo" placeholder="Número objetivo" />
                </x-filament::input.wrapper>
                <x-filament::button wire:click="setObjetivo">Establecer</x-filament::button>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Intento</x-slot>
            <div class="flex items-end gap-3">
                <x-filament::input.wrapper>
                    <x-filament::input type="number" wire:model.live="intento" placeholder="Tu intento" />
                </x-filament::input.wrapper>
                <x-filament::button wire:click="probar">Probar</x-filament::button>
            </div>
            @if ($this->mensaje)
                <div class="mt-2 text-sm">Respuesta: <strong>{{ $this->mensaje }}</strong></div>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>
