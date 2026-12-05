<?php
namespace App\Model;
use flight\ActiveRecord;

class AuditLog extends ActiveRecord
{
    public function __construct($db)
    {
        parent::__construct($db, 'audit_logs');
    }
}