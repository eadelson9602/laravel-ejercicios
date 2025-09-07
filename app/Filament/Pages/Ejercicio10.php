<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio10Service;

class Ejercicio10 extends Page
{
    protected string $view = 'filament.pages.ejercicio10';

    public array $items = [];
    public int $limit = 200; // para no renderizar los 100k de golpe

    public function generar(): void
    {
        $gen = (new Ejercicio10Service())->generarContador();
        $this->items = [];
        $i = 0;
        foreach ($gen as $v) {
            $this->items[] = $v;
            $i++;
            if ($i >= $this->limit) break;
        }
    }
}
