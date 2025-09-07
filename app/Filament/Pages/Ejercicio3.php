<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio3Service;

class Ejercicio3 extends Page
{
    protected string $view = 'filament.pages.ejercicio3';

    public ?int $cantidad = 10;
    public ?int $resultado = null;

    public function calcular(): void
    {
        $service = new Ejercicio3Service();
        $this->resultado = $service->productoPrimerosImpares((int) ($this->cantidad ?? 10));
    }
}
