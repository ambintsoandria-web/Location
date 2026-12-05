<?php
namespace App\Model;

use flight\ActiveRecord;
class User extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'users');
    }
}