<?php

namespace FacturaScripts\Plugins\IeProyectosFundacion\Extension\Controller;

use Closure;

class ListProyecto
{
	public function createViews(): Closure
	{
		return function()
		{
			$programs = $this->codeModel->all('proyectos_programas', 'programid', 'programname');
			$this->addFilterSelect('ListProyecto', 'programid', 'Programa', 'programid', $programs);

			$types = $this->codeModel->all('proyectos_tipos', 'typeprojectid', 'typeprojectname');
			$this->addFilterSelect('ListProyecto', 'typeprojectid', 'Tipo', 'typeprojectid', $types);
		};
	}
}
