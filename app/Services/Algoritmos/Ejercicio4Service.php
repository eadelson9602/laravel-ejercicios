<?php

namespace App\Services\Algoritmos;

class Ejercicio4Service
{
  public function factorial(int $n): int
  {
    if ($n < 0) {
      throw new \InvalidArgumentException('El factorial no está definido para negativos');
    }
    $resultado = 1;
    for ($i = 2; $i <= $n; $i++) {
      $resultado *= $i;
    }
    return $resultado;
  }
}
