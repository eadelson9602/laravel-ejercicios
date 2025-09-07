<?php

namespace App\Services\Algoritmos;

class Ejercicio2Service
{
    public function comparar(int $objetivo, int $intento): string
    {
        if ($intento === $objetivo) {
            return 'acertaste';
        }

        return $intento < $objetivo ? 'mayor' : 'menor';
    }
}
