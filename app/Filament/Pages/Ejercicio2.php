<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio2Service;

class Ejercicio2 extends Page
{
    protected string $view = 'filament.pages.ejercicio2';

    public ?int $objetivo = null;
    public ?int $intento = null;
    public ?string $mensaje = null;

    public function setObjetivo(): void
    {
        if ($this->objetivo === null) return;
        $this->mensaje = 'Objetivo establecido. ¡Adivina!';
    }

    public function probar(): void
    {
        if ($this->objetivo === null || $this->intento === null) return;
        $service = new Ejercicio2Service();
        $resp = $service->comparar((int) $this->objetivo, (int) $this->intento);
        $this->mensaje = $resp;
        if ($resp === 'acertaste') {
            $this->intento = null;
        }
    }
}
