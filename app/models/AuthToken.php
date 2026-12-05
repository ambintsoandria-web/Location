<?php
namespace App\Model;
use flight\ActiveRecord;

class AuthToken extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'auth_tokens');
    }
}