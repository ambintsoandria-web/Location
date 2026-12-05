<?php
namespace App\Model;
use flight\ActiveRecord;

class Bien extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'biens');
    }
}