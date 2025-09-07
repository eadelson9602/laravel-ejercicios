<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::section>
            <x-slot name="heading">Ingresa 10 números</x-slot>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                @foreach (range(0, 9) as $i)
                    <x-filament::input.wrapper>
                        <x-filament::input type="number" wire:model.live="inputs.{{ $i }}" />
                    </x-filament::input.wrapper>
                @endforeach
            </div>
            <div class="mt-3">
                <x-filament::button wire:click="calcular">Calcular</x-filament::button>
            </div>
        </x-filament::section>

        @if (!is_null($this->mediaPositivos))
            <x-filament::section>
                <x-slot name="heading">Resultados</x-slot>
                <div class="space-y-1">
                    <div>Media positivos: <strong>{{ number_format($this->mediaPositivos, 2) }}</strong></div>
                    <div>Media negativos: <strong>{{ number_format($this->mediaNegativos, 2) }}</strong></div>
                    <div>Cantidad de ceros: <strong>{{ $this->ceros }}</strong></div>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
