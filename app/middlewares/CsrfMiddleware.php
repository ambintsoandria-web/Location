<?php

namespace app\middlewares;

class CsrfMiddleware
{
    public function before(array $params): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf_token(), input('csrf'))) {
            stop_request(403, 'Le formulaire a expiré. Rechargez la page puis réessayez.');
        }
    }
}
