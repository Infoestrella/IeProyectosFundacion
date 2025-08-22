<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion\Extension\Controller;

use Closure;

class ListTareaProyecto
{
    public function createViews(): Closure
    {
        return function(){
            $tasktypes = $this->codeModel->all('tareas_tipos', 'tasktypeid', 'tasktypename');
            $this->addFilterSelect('ListTareaProyecto', 'tasktypeid', 'Tipo', 'tasktypeid', $tasktypes);
        };
    }
}
