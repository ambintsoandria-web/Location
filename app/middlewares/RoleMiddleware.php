<?php

namespace app\middlewares;

class RoleMiddleware
{
    private $roles;

    public function __construct($roles)
    {
        $this->roles = $roles;
    }

    public function before(array $params): void
    {
        if (!in_array($_SESSION['role'] ?? '', $this->roles, true)) {
            stop_request(403, 'Vous ne pouvez pas accéder à cet espace.');
        }
    }
}
