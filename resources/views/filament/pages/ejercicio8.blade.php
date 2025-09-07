<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::section>
            <x-slot name="heading">Ingresar 5 facturas</x-slot>
            <div class="space-y-4">
                @foreach ($this->facturas as $i => $f)
                    <div class="grid grid-cols-3 gap-3 items-end">
                        <x-filament::input.wrapper>
                            <x-filament::input type="number" wire:model.live="facturas.{{ $i }}.codigo"
                                placeholder="Código" />
                        </x-filament::input.wrapper>
                        <x-filament::input.wrapper>
                            <x-filament::input type="number" step="0.01"
                                wire:model.live="facturas.{{ $i }}.litros" placeholder="Litros" />
                        </x-filament::input.wrapper>
                        <x-filament::input.wrapper>
                            <x-filament::input type="number" step="0.01"
                                wire:model.live="facturas.{{ $i }}.precio" placeholder="Precio/Litro" />
                        </x-filament::input.wrapper>
                    </div>
                @endforeach
                <x-filament::button wire:click="calcular">Calcular</x-filament::button>
            </div>
        </x-filament::section>

        @if (!is_null($this->facturacionTotal))
            <x-filament::section>
                <x-slot name="heading">Resultados</x-slot>
                <div class="space-y-1">
                    <div>Facturación total: <strong>{{ number_format($this->facturacionTotal, 2) }}</strong></div>
                    <div>Litros vendidos del artículo 1: <strong>{{ number_format($this->litrosArticulo1, 2) }}</strong>
                    </div>
                    <div>Facturas > 600: <strong>{{ $this->facturasMayores600 }}</strong></div>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
