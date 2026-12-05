<?php
namespace App\Model;
use flight\ActiveRecord;

class PaiementLoyer extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'paiements_loyers');
    }
}