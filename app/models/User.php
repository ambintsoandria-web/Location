<?php
namespace App\Model;

use flight\ActiveRecord;
class User extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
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

    public function getAll()
    {
        $statement = $this->db->query('SELECT id, nom, prenom, email, telephone, role, created_at, deleted_at
            FROM users
            WHERE role <> \'ADMIN\'
            ORDER BY id DESC');
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getUtilisateurActif($id)
    {
        return $this->isNull('deleted_at')->find($id);
    }

    public function getPublicProfile($id)
    {
        $statement = $this->db->prepare('SELECT id, nom, prenom, email, telephone, role, created_at
            FROM users
            WHERE id = ? AND deleted_at IS NULL');
        $statement->execute([$id]);
        return $statement->fetch(\PDO::FETCH_OBJ);
    }

    public function activate()
    {
        $this->deleted_at = null;
        return $this->update();
    }

    public function deactivate()
    {
        $this->deleted_at = date('Y-m-d H:i:s');
        return $this->update();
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

    public function createUser($nom, $prenom, $email, $telephone, $password, $role)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
        $this->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        $this->role = $role;
        $this->email_verifie = 0;
        return $this->insert();
    }

    public function login($email, $password)
    {
        $this->eq('email', $email)->find();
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

    public function updateProfile($nom, $prenom, $email, $telephone, $newPassword = null)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->telephone = $telephone;
        if ($newPassword !== null) {
            $this->mot_de_passe = password_hash($newPassword, PASSWORD_DEFAULT);
        }
        return $this->update();
    }

}
