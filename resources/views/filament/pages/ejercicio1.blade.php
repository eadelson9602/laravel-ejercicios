<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex items-end gap-3">
            <x-filament::input.wrapper>
                <x-filament::input type="number" wire:model.live="input" placeholder="Ingresa un número" />
            </x-filament::input.wrapper>
            <x-filament::button wire:click="addNumero">Agregar</x-filament::button>
        </div>

        @if (!empty($this->resultados))
            <x-filament::section>
                <x-slot name="heading">Resultados (se detiene en negativo)</x-slot>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    @foreach ($this->resultados as $r)
                        <div class="p-2 border rounded">
                            {{ $r['numero'] }}^2 = <strong>{{ $r['cuadrado'] }}</strong>
                        </div>
                    @endforeach
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
