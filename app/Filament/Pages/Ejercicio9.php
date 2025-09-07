<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio9Service;

class Ejercicio9 extends Page
{
    protected string $view = 'filament.pages.ejercicio9';

    public ?int $n = null;
    public array $sueldos = [];
    public ?float $maximo = null;

    public function actualizarCantidad(): void
    {
        $cantidad = max(0, (int) ($this->n ?? 0));
        $this->sueldos = array_pad([], $cantidad, null);
        $this->maximo = null;
    }

    public function calcular(): void
    {
        $datos = [];
        foreach ($this->sueldos as $s) {
            if ($s === null || $s === '') continue;
            $datos[] = (float) $s;
        }
        $this->maximo = (new Ejercicio9Service())->sueldoMaximo($datos);
    }
}
