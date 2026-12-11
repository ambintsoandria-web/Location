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

    public function getAgentsForFilter()
    {
        $statement = $this->db->query("SELECT id, nom, prenom, deleted_at
            FROM users
            WHERE role = 'AGENT'
            ORDER BY nom ASC, prenom ASC, id ASC");
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getUtilisateurActif($id)
    {
        return $this->isNull('deleted_at')->find($id);
    }

    public function getPublicProfile($id)
    {
        $statement = $this->db->prepare('SELECT id, nom, prenom, email, telephone, role, created_at, email_verifie, pending_email, email_verified_at
            FROM users
            WHERE id = ? AND deleted_at IS NULL');
        $statement->execute([$id]);
        return $statement->fetch(\PDO::FETCH_OBJ);
    }

    private function getFiltresListe($recherche, $role, $etat)
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($recherche !== '') {
            $sql .= ' AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)';
            $params[] = '%' . $recherche . '%';
            $params[] = '%' . $recherche . '%';
            $params[] = '%' . $recherche . '%';
        }
        if ($role !== '') {
            $sql .= ' AND role = ?';
            $params[] = $role;
        }
        if ($etat === 'actif') {
            $sql .= ' AND deleted_at IS NULL';
        } elseif ($etat === 'inactif') {
            $sql .= ' AND deleted_at IS NOT NULL';
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getNombreUtilisateurs($recherche, $role, $etat)
    {
        $filters = $this->getFiltresListe($recherche, $role, $etat);
        $statement = $this->db->prepare('SELECT COUNT(*) FROM users' . $filters['sql']);
        $statement->execute($filters['params']);
        return (int) $statement->fetchColumn();
    }

    public function getListeUtilisateurs($recherche, $role, $etat, $tri, $page)
    {
        $filters = $this->getFiltresListe($recherche, $role, $etat);
        $order = $tri === 'nom' ? 'nom ASC, prenom ASC, id DESC' : 'id DESC';
        $offset = (max(1, (int) $page) - 1) * 10;
        $sql = 'SELECT id, nom, prenom, email, telephone, role, created_at, deleted_at FROM users';
        $statement = $this->db->prepare($sql . $filters['sql'] . ' ORDER BY ' . $order . ' LIMIT 10 OFFSET ' . $offset);
        $statement->execute($filters['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function activate()
    {
        $this->deleted_at = null;
        return $this->update();
    }

    public function deactivate($actorId = null)
    {
        $this->db->beginTransaction();
        try {
            $this->deleted_at = date('Y-m-d H:i:s');
            $this->update();
            (new AuditLog($this->db))->record('DESACTIVATION_UTILISATEUR', $actorId, $this->id);
            $this->db->commit();
            return $this;
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function changeRole($role, $actorId)
    {
        if (!in_array($role, ['CLIENT', 'AGENT', 'ADMIN'], true)) {
            throw new \DomainException('Rôle invalide.', 422);
        }
        if ($this->role === $role) {
            return;
        }
        $this->db->beginTransaction();
        try {
            $this->role = $role;
            $this->update();
            (new AuditLog($this->db))->record('CHANGEMENT_ROLE', $actorId, $this->id);
            $this->db->commit();
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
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
        return $this->insertWithDefaultPreference();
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
        return $this->insertWithDefaultPreference();
    }

    private function insertWithDefaultPreference()
    {
        $ownsTransaction = !$this->db->inTransaction();
        if ($ownsTransaction) {
            $this->db->beginTransaction();
        }

        try {
            $this->insert();
            (new UserPreference($this->db))->createDefaultForUser($this->id);

            if ($ownsTransaction) {
                $this->db->commit();
            }
            return $this;
        } catch (\Throwable $error) {
            if ($ownsTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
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
        return $this->insertWithDefaultPreference();
    }
    public function getDeletedUsers()
    {
        return $this->isNotNull('deleted_at')->findAll();
    }

    public function changePassword($password)
    {
        $this->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        return $this->update();
    }

    public function updateProfile($nom, $prenom, $email, $telephone, $newPassword = null)
    {
        $this->db->beginTransaction();
        try {
            $this->requestEmailChange($email);
            $this->nom = $nom;
            $this->prenom = $prenom;
            $this->telephone = $telephone;
            if ($newPassword !== null) {
                $this->mot_de_passe = password_hash($newPassword, PASSWORD_DEFAULT);
            }
            $this->update();
            $this->db->commit();
            return $this;
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function requestEmailChange($email)
    {
        $target = $email === $this->email ? null : $email;
        if ($target !== $this->pending_email) {
            (new AuthToken($this->db))->invalidateVerification($this->id);
            $this->pending_email = $target;
            $this->update();
        }
        return $this;
    }

    public function verifyEmail()
    {
        if ($this->pending_email) {
            $existing = (new self($this->db))->getByEmail($this->pending_email);
            if ($existing->id && (int) $existing->id !== (int) $this->id) {
                throw new \DomainException('Cette adresse email est deja utilisee.', 409);
            }
            $this->email = $this->pending_email;
            $this->pending_email = null;
        }
        $this->email_verifie = 1;
        $this->email_verified_at = gmdate('Y-m-d H:i:s');
        return $this->update();
    }
}
