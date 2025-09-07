<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio7Service;

class Ejercicio7 extends Page
{
    protected string $view = 'filament.pages.ejercicio7';

    public ?int $n = null;
    public array $tabla = [];
    public ?string $error = null;

    public function generar(): void
    {
        $this->error = null;
        try {
            $service = new Ejercicio7Service();
            $this->tabla = $service->tablaMultiplicar((int) $this->n);
        } catch (\Throwable $e) {
            $this->tabla = [];
            $this->error = $e->getMessage();
        }
    }
}
