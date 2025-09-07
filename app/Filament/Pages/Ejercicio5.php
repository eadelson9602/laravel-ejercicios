<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio5Service;

class Ejercicio5 extends Page
{
    protected string $view = 'filament.pages.ejercicio5';

    /** @var array<int|float|null> */
    public array $inputs = [null, null, null, null, null, null, null, null, null, null];
    public ?float $mediaPositivos = null;
    public ?float $mediaNegativos = null;
    public int $ceros = 0;

    public function calcular(): void
    {
        $filtrados = [];
        foreach ($this->inputs as $v) {
            if ($v === null || $v === '') continue;
            $filtrados[] = (float) $v;
        }
        $service = new Ejercicio5Service();
        $r = $service->procesar($filtrados);
        $this->mediaPositivos = $r['media_positivos'];
        $this->mediaNegativos = $r['media_negativos'];
        $this->ceros = $r['ceros'];
    }
}
