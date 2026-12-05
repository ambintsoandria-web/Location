<?php
namespace App\Model;
use flight\ActiveRecord;

class Contrat extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'contrats');
    }
}