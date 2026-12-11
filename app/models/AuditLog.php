<?php
namespace App\Model;
use flight\ActiveRecord;

class AuditLog extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'audit_logs');
    }

    public function record($action, $userId, $targetId)
    {
        $tables = [
            'CONNEXION_ECHOUEE' => 'users',
            'ARCHIVAGE_BIEN' => 'biens',
            'SUPPRESSION_BIEN' => 'biens',
            'DESACTIVATION_UTILISATEUR' => 'users',
            'CHANGEMENT_ROLE' => 'users',
        ];
        if (!isset($tables[$action])) {
            throw new \InvalidArgumentException('Action de journal inconnue.');
        }
        $this->user_id = $userId;
        $this->action = $action;
        $this->table_cible = $tables[$action];
        $this->enregistrement_id = $targetId;
        $this->created_at = date('Y-m-d H:i:s');
        return $this->insert();
    }

    public function failedLogin($email)
    {
        $user = (new User($this->db))->getByEmail($email);
        return $this->record('CONNEXION_ECHOUEE', $user->id ?: null, $user->id ?: 0);
    }

    private function filters($action, $userId, $date)
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($action !== '') {
            $sql .= ' AND a.action = ?';
            $params[] = $action;
        }
        if ($userId !== '') {
            $sql .= ' AND a.user_id = ?';
            $params[] = $userId;
        }
        if ($date !== '') {
            $sql .= ' AND a.created_at >= ? AND a.created_at < ?';
            $params[] = $date . ' 00:00:00';
            $params[] = date('Y-m-d', strtotime($date . ' +1 day')) . ' 00:00:00';
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getTotal($action, $userId, $date)
    {
        $filters = $this->filters($action, $userId, $date);
        $statement = $this->db->prepare('SELECT COUNT(*) FROM audit_logs a' . $filters['sql']);
        $statement->execute($filters['params']);
        return (int) $statement->fetchColumn();
    }

    public function getPage($action, $userId, $date, $page)
    {
        $filters = $this->filters($action, $userId, $date);
        $offset = (max(1, (int) $page) - 1) * 10;
        $sql = 'SELECT a.id, a.action, a.user_id, a.table_cible, a.enregistrement_id, a.created_at,
            u.prenom, u.nom FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id';
        $statement = $this->db->prepare($sql . $filters['sql'] . ' ORDER BY a.id DESC LIMIT 10 OFFSET ' . $offset);
        $statement->execute($filters['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getActions()
    {
        return $this->db->query('SELECT DISTINCT action FROM audit_logs ORDER BY action')->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function getUsers()
    {
        return $this->db->query('SELECT DISTINCT u.id, u.prenom, u.nom FROM users u JOIN audit_logs a ON a.user_id = u.id ORDER BY u.nom, u.prenom')->fetchAll(\PDO::FETCH_OBJ);
    }
}
