<?php

namespace Facturascripts\Plugins\IeProyectosFundacion\Controller;

use FacturaScripts\Core\Lib\ExtendedController\EditController;

class EditEntry extends EditController
{
    public function getModelClassName(): string
    {
        return 'Entry';
    }

    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['title'] = 'entry';
        $data['icon'] = 'fa-solid fa-bars-progress';
        return $data;
    }

    protected function createViews()
    {
        parent::createViews();
    }

    protected function loadData($viewName, $view)
    {
        parent::loadData($viewName, $view);
        //Si los datos son nuevos, el usuario es el que está logueado
        if(!$this->views[$viewName]->model->exists()){
            $this->views[$viewName]->model->user = $this->user->nick;
        }
    }
}
