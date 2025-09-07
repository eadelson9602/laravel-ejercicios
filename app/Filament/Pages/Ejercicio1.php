<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio1Service;

class Ejercicio1 extends Page
{
    protected string $view = 'filament.pages.ejercicio1';

    public ?int $input = null;
    public array $numeros = [];
    public array $resultados = [];

    public function addNumero(): void
    {
        if ($this->input === null) {
            return;
        }

        $this->numeros[] = (int) $this->input;
        $this->input = null;

        $service = new Ejercicio1Service();
        $this->resultados = $service->calcularCuadrados($this->numeros);
    }
}
