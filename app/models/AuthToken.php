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

    public function invalidateVerification($userId)
    {
        $statement = $this->db->prepare("UPDATE auth_tokens SET utilise = 1 WHERE user_id = ? AND type = 'EMAIL_VERIFICATION' AND utilise = 0");
        $statement->execute([$userId]);
    }

    public function createVerification($user)
    {
        $token = bin2hex(random_bytes(32));
        $this->db->beginTransaction();
        try {
            $this->invalidateVerification($user->id);
            $this->user_id = $user->id;
            $this->email_cible = $user->pending_email ?: $user->email;
            $this->token_hash = hash('sha256', $token);
            $this->type = 'EMAIL_VERIFICATION';
            $this->expires_at = gmdate('Y-m-d H:i:s', time() + 86400);
            $this->utilise = 0;
            $this->insert();
            $this->db->commit();
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
        return $token;
    }

    public function verifyEmail($token)
    {
        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            throw new \DomainException('Lien invalide, expiré ou déjà utilisé.', 400);
        }
        $this->db->beginTransaction();
        try {
            $record = $this->eq('token_hash', hash('sha256', $token))->eq('type', 'EMAIL_VERIFICATION')->eq('utilise', 0)->find();
            if (!$record->id || $record->expires_at <= gmdate('Y-m-d H:i:s')) {
                throw new \DomainException('Lien invalide, expiré ou déjà utilisé.', 400);
            }
            $user = (new User($this->db))->getUtilisateurActif($record->user_id);
            if (!$user->id) {
                throw new \DomainException('Ce compte est indisponible.', 400);
            }
            if ($record->email_cible !== ($user->pending_email ?: $user->email)) {
                throw new \DomainException('Ce lien ne correspond plus à votre adresse.', 400);
            }
            $statement = $this->db->prepare('UPDATE auth_tokens SET utilise = 1 WHERE id = ? AND utilise = 0');
            $statement->execute([$record->id]);
            if ($statement->rowCount() !== 1) {
                throw new \DomainException('Ce lien a déjà été utilisé.', 400);
            }
            $user->verifyEmail();
            $this->db->commit();
            return $user;
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function creerTokenPourReinitMotDePasse($email)
    {
        $token = bin2hex(random_bytes(32)); // envoyé par email
        $token_hash = hash('sha256', $token); // enregistré dans la base de données

        $user = (new User($this->db))->getByEmail($email);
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
        $user = (new User($this->db))->getByEmail($email);
        if (!empty($user->data)) {
            return !empty($this->gt("created_at", $date_recent)->eq("user_id", $user->id)->find()->data);
        }
        return false;
    }
}
