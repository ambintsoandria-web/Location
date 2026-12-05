<?php
namespace App\Model;
use flight\ActiveRecord;

class BienPhoto extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'bien_photos');
    }
}