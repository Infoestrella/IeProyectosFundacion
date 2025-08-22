<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion\Controller;

use FacturaScripts\Core\Base\DataBase\DataBaseWhere;
use FacturaScripts\Core\Lib\ExtendedController\ListController;

class ListTareaProyecto extends ListController
{
    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = 'projects';
        $data['title'] = 'tasks';
        $data['icon'] = 'fas fa-project-diagram';
        return $data;
    }

    protected function createViews()
    {
        $this->createViewsTasks();
        $this->createViewsPrivateTasks();
    }

    protected function createViewsPrivateTasks(string $viewName = 'ListTareaProyecto-private')
    {
        $this->addView($viewName, 'Join\TareaProyecto', 'private', 'fas fa-unlock-alt');
        $this->addOrderBy($viewName, ['fecha'], 'date', 2);
        $this->addOrderBy($viewName, ['fechainicio'], 'start-date');
        $this->addOrderBy($viewName, ['fechafin'], 'end-date');
        $this->addOrderBy($viewName, ['nombre'], 'name');
        $this->addSearchFields($viewName, ['tareas.nombre', 'tareas.descripcion']);

        $this->addFilterPeriod($viewName, 'fecha', 'date', 'tareas.fecha');
        $this->addFilterAutocomplete($viewName, 'idproyecto', 'project', 'tareas.idproyecto', 'proyectos', 'idproyecto', 'nombre');

        $status = $this->codeModel->all('tareas_fases', 'idfase', 'nombre');
        $this->addFilterSelect($viewName, 'idfase', 'phase', 'tareas.idfase', $status);
    }

    protected function createViewsTasks(string $viewName = 'ListTareaProyecto')
    {
        $this->addView($viewName, 'TareaProyecto', 'tasks', 'fas fa-project-diagram');
        $this->addOrderBy($viewName, ['fecha'], 'date', 2);
        $this->addOrderBy($viewName, ['fechainicio'], 'start-date');
        $this->addOrderBy($viewName, ['fechafin'], 'end-date');
        $this->addOrderBy($viewName, ['nombre'], 'title');
        $this->addSearchFields($viewName, ['tareas.nombre', 'tareas.descripcion']);

        $this->addFilterPeriod($viewName, 'fecha', 'date', 'tareas.fecha');
        $this->addFilterAutocomplete($viewName, 'idproyecto', 'project', 'tareas.idproyecto', 'proyectos', 'idproyecto', 'nombre');

        $status = $this->codeModel->all('tareas_fases', 'idfase', 'nombre');
        $this->addFilterSelect($viewName, 'idfase', 'phase', 'tareas.idfase', $status);
    }

    protected function loadData($viewName, $view)
    {
        switch ($viewName) {
            case 'ListTareaProyecto':
                if ($this->user->admin) {
                    $view->loadData();
                    break;
                }
                $where = [
                    new DataBaseWhere('proyectos.idempresa', $this->user->idempresa),
                    new DataBaseWhere('proyectos.privado', false)
                ];
                $view->loadData('', $where);
                break;

            case 'ListTareaProyecto-private':
                $sql = 'SELECT idproyecto FROM proyectos WHERE nick = ' . $this->dataBase->var2str($this->user->nick)
                    . ' UNION SELECT idproyecto FROM proyectos_users WHERE nick = ' . $this->dataBase->var2str($this->user->nick);
                $where = [
                    new DataBaseWhere('proyectos.privado', true),
                    new DataBaseWhere('tareas.idproyecto', $sql, 'IN')
                ];
                $view->loadData('', $where);
                break;

            default:
                $view->loadData();
        }
    }
}
