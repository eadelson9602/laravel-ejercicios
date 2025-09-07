<?php

namespace App\Services\Algoritmos;

class Ejercicio1Service
{
    public function calcularCuadrados(array $numeros): array
    {
        $resultados = [];
        foreach ($numeros as $num) {
            if ($num < 0) break;
            $resultados[] = ['numero' => $num, 'cuadrado' => $num * $num];
        }
        return $resultados;
    }
}
