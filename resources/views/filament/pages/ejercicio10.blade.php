<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex items-end gap-3">
            <x-filament::input.wrapper>
                <x-filament::input type="number" min="1" max="100000" wire:model.live="limit"
                    placeholder="Cantidad a mostrar" />
            </x-filament::input.wrapper>
            <x-filament::button wire:click="generar">Generar</x-filament::button>
        </div>
        @if (!empty($this->items))
            <x-filament::section>
                <x-slot name="heading">Contador ({{ count($this->items) }} items)</x-slot>
                <div class="grid grid-cols-5 md:grid-cols-10 gap-1 text-sm">
                    @foreach ($this->items as $v)
                        <div class="p-1 border rounded text-center font-mono">{{ implode('-', str_split($v)) }}</div>
                    @endforeach
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
