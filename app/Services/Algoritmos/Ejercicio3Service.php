<?php

namespace App\Services\Algoritmos;

class Ejercicio3Service
{
    public function productoPrimerosImpares(int $cantidad = 10): int
    {
        $producto = 1;

        $contador = 0;
        $numero = 1;
        while ($contador < $cantidad) {
            $producto *= $numero;
            $contador++;
            $numero += 2;
        }

        return $producto;
    }
}
