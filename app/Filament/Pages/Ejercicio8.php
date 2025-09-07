<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio8Service;

class Ejercicio8 extends Page
{
    protected string $view = 'filament.pages.ejercicio8';

    public array $facturas = [
        ['codigo' => 1, 'litros' => null, 'precio' => null],
        ['codigo' => 2, 'litros' => null, 'precio' => null],
        ['codigo' => 3, 'litros' => null, 'precio' => null],
        ['codigo' => 1, 'litros' => null, 'precio' => null],
        ['codigo' => 2, 'litros' => null, 'precio' => null],
    ];

    public ?float $facturacionTotal = null;
    public ?float $litrosArticulo1 = null;
    public int $facturasMayores600 = 0;

    public function calcular(): void
    {
        $datos = [];
        foreach ($this->facturas as $f) {
            if ($f['litros'] === null || $f['precio'] === null) continue;
            $datos[] = [
                'codigo' => (int) $f['codigo'],
                'litros' => (float) $f['litros'],
                'precio' => (float) $f['precio'],
            ];
        }
        $r = (new Ejercicio8Service())->procesarFacturas($datos);
        $this->facturacionTotal = $r['facturacion_total'];
        $this->litrosArticulo1 = $r['litros_articulo_1'];
        $this->facturasMayores600 = $r['facturas_mayores_600'];
    }
}
