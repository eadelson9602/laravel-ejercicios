<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\Algoritmos\Ejercicio4Service;

class Ejercicio4 extends Page
{
    protected string $view = 'filament.pages.ejercicio4';

    public ?int $n = null;
    public ?int $resultado = null;
    public ?string $error = null;

    public function calcular(): void
    {
        $this->error = null;
        try {
            $service = new Ejercicio4Service();
            $this->resultado = $service->factorial((int) $this->n);
        } catch (\Throwable $e) {
            $this->resultado = null;
            $this->error = $e->getMessage();
        }
    }
}
