<?php
namespace App\Model;
use flight\ActiveRecord;

class Incident extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'incidents');
    }
}