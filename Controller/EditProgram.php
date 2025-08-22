<?php

namespace Facturascripts\Plugins\IeProyectosFundacion\Controller;

use FacturaScripts\Core\Base\DataBase\DataBaseWhere;
use FacturaScripts\Core\Lib\ExtendedController\EditController;

class EditProgram extends EditController
{
    public function getModelClassName(): string
    {
        return 'Program';
    }

    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['title'] = 'Program';
        $data['icon'] = 'fas fa-wrench';
        return $data;
    }

    protected function createViews()
    {
        parent::createViews();
        $this->addListView('ListProyecto', 'Proyecto', 'Proyectos');
    }

    protected function loadData($viewName, $view)
    {
        switch ($viewName) {
            case 'ListProyecto':
                $programid = $this->getViewModelValue('EditProgram', 'programid');
                $where = [new DataBaseWhere('programid', $programid)];
                $view->loadData('', $where);
                break;

            case 'EditProgram':
                parent::loadData($viewName, $view);
                //Si los datos son nuevos, el usuario es el que está logueado
                if(!$this->views[$viewName]->model->exists()){
                    $this->views[$viewName]->model->user = $this->user->nick;
                }
                break;
        }
    }
}
