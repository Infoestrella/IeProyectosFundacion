<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion\Controller;

use FacturaScripts\Core\Lib\ExtendedController\ListController;

class ListEntry extends ListController
{
    public function getPageData(): array
    {
        $pageData = parent::getPageData();
        $pageData['menu'] = 'projects';
        $pageData['title'] = 'entries';
        $pageData['icon'] = 'fa-solid fa-bars-progress';

        return $pageData;
    }

    protected function createViews(string $viewName = 'ListEntry')
    {
        $this->addView($viewName, 'Entry');

        $this->addSearchFields($viewName, ['notes']);
        $this->addFilterPeriod($viewName, 'date', 'date', 'date');
        $this->addFilterAutocomplete($viewName, 'codcliente', 'customer', 'codcliente', 'clientes', 'codcliente', 'nombre');
        $this->addFilterAutocomplete($viewName, 'idproyecto', 'project', 'idproyecto', 'proyectos', 'idproyecto', 'nombre');
        $this->addFilterAutocomplete($viewName, 'programid', 'program', 'programid', 'proyectos_programas', 'programid', 'programname');
    }
}