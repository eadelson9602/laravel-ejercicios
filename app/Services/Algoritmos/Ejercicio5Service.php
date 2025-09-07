<?php

namespace App\Services\Algoritmos;

class Ejercicio5Service
{
  public function procesar(array $numeros): array
  {
    $positivos = [];
    $negativos = [];
    $ceros = 0;

    foreach ($numeros as $n) {
      if ($n > 0) {
        $positivos[] = $n;
      } elseif ($n < 0) {
        $negativos[] = $n;
      } else {
        $ceros++;
      }
    }

    $mediaPos = count($positivos) ? array_sum($positivos) / count($positivos) : 0;
    $mediaNeg = count($negativos) ? array_sum($negativos) / count($negativos) : 0;

    return [
      'media_positivos' => $mediaPos,
      'media_negativos' => $mediaNeg,
      'ceros' => $ceros,
    ];
  }
}
