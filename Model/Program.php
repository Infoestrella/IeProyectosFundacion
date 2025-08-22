<?php

namespace Facturascripts\Plugins\IeProyectosFundacion\Model;

use FacturaScripts\Core\Model\Base;

class Program extends Base\ModelClass
{
    use Base\ModelTrait;

    public $programid;
    public $programname;

    public function clear()
    {
    }

    public static function primaryColumn(): string
    {
        return 'programid';
    }

    public static function tableName(): string
    {
        return 'proyectos_programas';
    }
}
