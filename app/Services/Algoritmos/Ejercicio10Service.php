<?php

namespace App\Services\Algoritmos;

class Ejercicio10Service
{
  /**
   * Genera una lista de strings del 00000 al 99999
   */
  public function generarContador(): \Generator
  {
    for ($i = 0; $i <= 99999; $i++) {
      yield str_pad((string) $i, 5, '0', STR_PAD_LEFT);
    }
  }
}
