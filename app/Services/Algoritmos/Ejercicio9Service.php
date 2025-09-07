<?php

namespace App\Services\Algoritmos;

class Ejercicio9Service
{
  public function sueldoMaximo(array $sueldos): float
  {
    return empty($sueldos) ? 0.0 : max($sueldos);
  }
}
