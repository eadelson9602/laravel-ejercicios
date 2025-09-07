<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::section>
            <x-slot name="heading">Cantidad de sueldos</x-slot>
            <div class="flex items-end gap-3">
                <x-filament::input.wrapper>
                    <x-filament::input type="number" min="0" wire:model.live="n" placeholder="N" />
                </x-filament::input.wrapper>
                <x-filament::button wire:click="actualizarCantidad">Actualizar</x-filament::button>
            </div>
        </x-filament::section>
        @if (!empty($this->sueldos))
            <x-filament::section>
                <x-slot name="heading">Ingresar sueldos</x-slot>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach ($this->sueldos as $i => $s)
                        <x-filament::input.wrapper>
                            <x-filament::input type="number" step="0.01"
                                wire:model.live="sueldos.{{ $i }}" />
                        </x-filament::input.wrapper>
                    @endforeach
                </div>
                <div class="mt-3">
                    <x-filament::button wire:click="calcular">Calcular máximo</x-filament::button>
                </div>
            </x-filament::section>
        @endif

        @if (!is_null($this->maximo))
            <x-filament::section>
                <x-slot name="heading">Resultado</x-slot>
                <div>Sueldo máximo: <strong>{{ number_format($this->maximo, 2) }}</strong></div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
