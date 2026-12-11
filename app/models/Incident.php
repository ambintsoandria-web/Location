<?php
namespace App\Model;
use flight\ActiveRecord;

class Incident extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'incidents');
    }

    public function getById($id)
    {
        return $this->find($id);
    }

    public function createIncident($contrat_id, $titre, $description, $priorite)
    {
        $this->contrat_id = $contrat_id;
        $this->titre = $titre;
        $this->description = $description;
        $this->priorite = $priorite;
        $this->statut = 'OUVERT';
        $this->insert();
        return $this;
    }

    public function markResolu($commentaire_resolution)
    {
        $this->statut = 'RESOLU';
        $this->commentaire_resolution = $commentaire_resolution;
        $this->resolved_at = date('Y-m-d H:i:s');
        $this->update();
    }

    public function getByAgent($userId)
    {
        $statement = $this->db->prepare('SELECT i.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM incidents i
            JOIN contrats c ON c.id = i.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id
            WHERE c.agent_id = ?
            ORDER BY i.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    private function getListFilters($filters, $agentId)
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($agentId !== null) {
            $sql .= ' AND c.agent_id = ?';
            $params[] = $agentId;
        } elseif ($filters['agent_id'] !== '') {
            $sql .= ' AND c.agent_id = ?';
            $params[] = $filters['agent_id'];
        }
        if ($filters['q'] !== '') {
            $sql .= ' AND (i.titre LIKE ? OR i.description LIKE ? OR b.titre LIKE ? OR b.quartier LIKE ? OR u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ?)';
            for ($index = 0; $index < 7; $index++) {
                $params[] = '%' . $filters['q'] . '%';
            }
        }
        if (in_array($filters['statut'], ['OUVERT', 'RESOLU'], true)) {
            $sql .= ' AND i.statut = ?';
            $params[] = $filters['statut'];
        }
        if ($filters['date_debut'] !== '') {
            $sql .= ' AND date(i.created_at) >= ?';
            $params[] = $filters['date_debut'];
        }
        if ($filters['date_fin'] !== '') {
            $sql .= ' AND date(i.created_at) <= ?';
            $params[] = $filters['date_fin'];
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getListCount($filters, $agentId = null)
    {
        $where = $this->getListFilters($filters, $agentId);
        $statement = $this->db->prepare('SELECT COUNT(*)
            FROM incidents i
            JOIN contrats c ON c.id = i.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id' . $where['sql']);
        $statement->execute($where['params']);
        return (int) $statement->fetchColumn();
    }

    public function getListPage($filters, $page, $agentId = null)
    {
        $orders = [
            'recent' => 'i.id DESC',
            'date_asc' => 'i.created_at ASC, i.id ASC',
            'date_desc' => 'i.created_at DESC, i.id DESC',
        ];
        $order = $orders[$filters['tri']] ?? $orders['recent'];
        $where = $this->getListFilters($filters, $agentId);
        $offset = (max(1, (int) $page) - 1) * 10;
        $statement = $this->db->prepare('SELECT i.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut,
                u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM incidents i
            JOIN contrats c ON c.id = i.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id' . $where['sql'] . ' ORDER BY ' . $order . ' LIMIT 10 OFFSET ' . $offset);
        $statement->execute($where['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getByClient($userId)
    {
        $statement = $this->db->prepare('SELECT i.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM incidents i
            JOIN contrats c ON c.id = i.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id
            WHERE c.locataire_id = ?
            ORDER BY i.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getOpenAgent($agentId)
    {
        $statement = $this->db->prepare("SELECT COUNT(*)
            FROM incidents i
            JOIN contrats c ON c.id = i.contrat_id
            WHERE c.agent_id = ? AND i.statut = 'OUVERT'");
        $statement->execute([$agentId]);
        return $statement->fetchColumn();
    }

}
