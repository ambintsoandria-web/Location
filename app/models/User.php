<?php
namespace App\Model;

use flight\ActiveRecord;
class User extends ActiveRecord
{

    public function __construct($db)
    {
        parent::__construct($db, 'users');
    }

    public function getById($id)
    {
        return $this->find($id);
    }

    public function getClientActif($id)
    {
        return $this->eq('role', 'CLIENT')->isNull('deleted_at')->find($id);
    }

    public function getByEmail($email)
    {
        return $this->eq('email', $email)->find();
    }

    public function getUtilisateurActif($id)
    {
        return $this->isNull('deleted_at')->find($id);
    }

    public function register($nom, $prenom, $email, $telephone, $password)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        $this->role = 'CLIENT';
        $this->email_verifie = 0;
        return $this->insert();
    }

    public function login($email, $password)
    {
        $this->eq('email', $email)->isNull('deleted_at')->find();
        if (!$this->id || !is_string($password)) {
            return null;
        }
        if (!password_verify($password, $this->mot_de_passe)) {
            return null;
        }
        return $this;
    }

    public function createDemoAccount($prenom, $nom, $email, $role, $password)
    {
        $existing = $this->getByEmail($email);
        if ($existing->id) {
            return $existing;
        }
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->email = $email;
        $this->role = $role;
        $this->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        $this->email_verifie = 0;
        return $this->insert();
    }

    public function changePassword($password)
    {
        $this->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        return $this->update();
    }

}
