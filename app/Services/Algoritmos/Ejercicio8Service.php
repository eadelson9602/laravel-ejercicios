<?php

namespace App\Services\Algoritmos;

class Ejercicio8Service
{
    public function procesarFacturas(array $facturas): array
    {
        // Cada factura: ['codigo' => int, 'litros' => float, 'precio' => float]
        $facturacionTotal = 0.0;
        $litrosArticulo1 = 0.0;
        $conteoMayores600 = 0;

        foreach ($facturas as $f) {
            $importe = $f['litros'] * $f['precio'];
            $facturacionTotal += $importe;
            if ((int) $f['codigo'] === 1) {
                $litrosArticulo1 += (float) $f['litros'];
            }
            if ($importe > 600) {
                $conteoMayores600++;
            }
        }

        return [
            'facturacion_total' => $facturacionTotal,
            'litros_articulo_1' => $litrosArticulo1,
            'facturas_mayores_600' => $conteoMayores600,
        ];
    }
}
