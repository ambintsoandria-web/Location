<?php

namespace App\Model;

use flight\ActiveRecord;

class TypeBien extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'type_biens');
    }

    public function getAll()
    {
        return $this->orderBy('libelle ASC')->findAll();
    }

    public function getByCode($code)
    {
        return $this->eq('code', $code)->find();
    }

    public function isValid($code)
    {
        $type = $this->getByCode($code);
        return !empty($type->id);
    }
}
