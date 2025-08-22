<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion;

use FacturaScripts\Core\Template\InitClass;

final class Init extends InitClass
{
    public function init(): void
    {
        $this->loadExtension(new Extension\Controller\ListCrmNota());
        $this->loadExtension(new Extension\Controller\ListProyecto());
        $this->loadExtension(new Extension\Controller\EditProyecto());
        $this->loadExtension(new Extension\Controller\ListTareaProyecto());
    }

    public function update(): void
    {
    }
    public function uninstall(): void
    {
        
    }
}
