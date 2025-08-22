<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion\Controller;

use FacturaScripts\Core\Lib\ExtendedController\ListController;

class ListProgram extends ListController
{
    public function getPageData(): array
    {
        $pageData = parent::getPageData();
        $pageData['menu'] = 'projects';
        $pageData['title'] = 'Programs';
        $pageData['icon'] = 'fas fa-question';

        return $pageData;
    }

    protected function createViews(string $viewName = 'ListProgram')
    {
        $this->addView($viewName, 'Program');
        $this->addSearchFields($viewName, ['programname']);
    }
}