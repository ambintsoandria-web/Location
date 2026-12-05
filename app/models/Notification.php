<?php
namespace App\Model;
use flight\ActiveRecord;

class Notification extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'notifications');
    }
}