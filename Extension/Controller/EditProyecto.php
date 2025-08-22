<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion\Extension\Controller;

use FacturaScripts\Core\Base\DataBase\DataBaseWhere;
use Closure;

class EditProyecto
{
    public function createViews(): Closure
    {
        return function(){
            parent::createViews();
            $this->addListView('ListCrmOportunidad', 'CrmOportunidad', 'Oportunidades');
        };
    }
    
    public function loadData(): Closure
    {
        return function($viewName, $view) {
            switch ($viewName) {
                case 'ListCrmOportunidad':
                    $idproyecto = $this->getViewModelValue($this->getMainViewName(), 'idproyecto');
                    $where = [new DataBaseWhere('idproyecto', $idproyecto)];
                    $view->loadData('', $where);
                    break;
            }
        };
    }
}