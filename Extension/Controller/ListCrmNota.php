<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion\Extension\Controller;

use Closure;

class ListCrmNota
{
    public function createViews(): Closure
    {
        return function()
        {
            unset($this->views['ListCrmNota-notices']);
        };
    }
}
