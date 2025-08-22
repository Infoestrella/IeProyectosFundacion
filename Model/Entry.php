<?php

namespace Facturascripts\Plugins\IeProyectosFundacion\Model;

use FacturaScripts\Core\Model\Base;
use FacturaScripts\Core\Tools;
use FacturaScripts\Core\Session;
use FacturaScripts\Core\Base\DataBase\DataBaseWhere;
use FacturaScripts\Plugins\Proyectos\Model\Proyecto;

class Entry extends Base\ModelClass
{
    use Base\ModelTrait;

    public $id;
    public $idproyecto;
    public $codcliente;
    public $creation_date;
    public $date;
    public $lastnick;
    public $lastupdate;
    public $nick;
    public $notes;
    public $programid;

    public function clear()
    {
    }

    public static function primaryColumn(): string
    {
        return 'id';
    }

    public static function tableName(): string
    {
        return 'entries';
    }

        public function test(): bool
    {

        if (empty($this->primaryColumnValue())) {
            $this->date = Tools::dateTime();
            $this->creation_date = Tools::dateTime();
            $this->last_nick = null;
            $this->last_update = null;
            $this->nick = Session::user()->nick;
        } else {
            $this->creation_date = $this->creationdate ?? Tools::dateTime();
            $this->last_nick = Session::user()->nick;
            $this->last_update = Tools::dateTime();
            $this->nick = $this->nick ?? Session::user()->nick;
        }

        $project = new Proyecto();
        $where = [new DataBaseWhere('idproyecto', $this->idproyecto)];
        $project->loadFromCode('', $where);
        $this->programid = $project->programid;

        return parent::test();    
    }
}
