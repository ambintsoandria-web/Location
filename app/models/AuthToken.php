<?php
namespace App\Model;
use flight\ActiveRecord;

class AuthToken extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'auth_tokens');
    }

    public function creerTokenPourReinitMotDePasse($email)
    {
        $token = bin2hex(random_bytes(32)); // envoyé par email
        $token_hash = hash('sha256', $token); // enregistré dans la base de données

        $user = new User($this->db)->getByEmail($email);
        if (!empty($user->data)) {
            $this->user_id = $user->id;
            $this->token_hash = $token_hash;
            $this->type = 'RESET_PASSWORD';
            $this->expires_at = date('Y-m-d H:i:s', time() + 3600); // après 1h
            $this->utilise = 0;
            $this->created_at = date('Y-m-d H:i:s', time());
            $this->insert();
        }

        return $token;
    }

    public function utiliserToken($token)
    {
        $token_hash = hash('sha256', $token);
        $maintenant = date('Y-m-d H:i:s', time());
        $auth_token = $this->gt("expires_at", $maintenant)->eq('token_hash', $token_hash)->eq('utilise', 0)->find();
        if (empty($auth_token->data)) {
            throw new \DomainException('Ce lien est invalide ou a expiré', 404);
        }
        $auth_token->utilise = 1;
        return $auth_token->update();
    }

    public function isThereTokenRecent($email)
    {
        $date_recent = date('Y-m-d H:i:s', time() - 60); // il y a 1 minute
        $user = new User($this->db)->getByEmail($email);
        if (!empty($user->data)) {
            return !empty($this->gt("created_at", $date_recent)->eq("user_id", $user->id)->find()->data);
        }
        return false;
    }
}
