<?php

namespace App\Services\Algoritmos;

class Ejercicio7Service
{
  public function tablaMultiplicar(int $n): array
  {
    if ($n < 0 || $n > 10) {
      throw new \InvalidArgumentException('El número debe estar entre 0 y 10');
    }
    $tabla = [];
    for ($i = 0; $i <= 10; $i++) {
      $tabla[] = [$n, $i, $n * $i];
    }
    return $tabla;
  }
}
