<?php
namespace App\Model;
use flight\ActiveRecord;

class Visite extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'visites');
    }

    public function getByBienIdList($bien_id)
    {
        return $this->eq('bien_id', $bien_id)->orderBy('date_visite ASC')->findAll();
    }

    public function getById($id)
    {
        return $this->find($id);
    }

    public function getDemandesClient($bien_id, $client_id)
    {
        return $this->eq('bien_id', $bien_id)->eq('client_id', $client_id)->findAll();
    }
    public function getVisitesJour($date)
    {
        return $this->like('date_visite', $date . '%')->findAll();
    }

    public function createVisite($bien_id, $client_id, $date_visite, $message_client)
    {
        $ownsTransaction = !$this->db->inTransaction();
        if ($ownsTransaction) {
            $this->db->beginTransaction();
        }

        try {
            $this->bien_id = $bien_id;
            $this->client_id = $client_id;
            $this->date_visite = str_replace('T', ' ', $date_visite) . ':00';
            $this->message_client = $message_client;
            $this->statut = 'EN_ATTENTE';
            $this->insert();

            (new HistoriqueStatutVisite($this->db))->saveInitialStatus($this->id, $client_id);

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

    public function markConfirmee($utilisateur_id)
    {
        (new HistoriqueStatutVisite($this->db))->saveStatutUpdate($this->id, $utilisateur_id, 'CONFIRMEE');
    }

    public function markRefused($utilisateur_id)
    {
        (new HistoriqueStatutVisite($this->db))->saveStatutUpdate($this->id, $utilisateur_id, 'ANNULEE');
    }

    public function markEffectuee($utilisateur_id)
    {
        (new HistoriqueStatutVisite($this->db))->saveStatutUpdate($this->id, $utilisateur_id, 'EFFECTUEE');
    }

    public function getDetailsById($id)
    {
        $statement = $this->db->prepare('SELECT v.*, b.titre AS bien_titre, b.quartier AS bien_quartier,
                b.reference AS bien_reference, b.adresse AS bien_adresse, b.agent_id,
                client.nom AS client_nom, client.prenom AS client_prenom, client.email AS client_email,
                agent.nom AS agent_nom, agent.prenom AS agent_prenom, agent.email AS agent_email
            FROM visites v
            JOIN biens b ON b.id = v.bien_id
            JOIN users client ON client.id = v.client_id
            JOIN users agent ON agent.id = b.agent_id
            WHERE v.id = ?');
        $statement->execute([$id]);
        return $statement->fetch(\PDO::FETCH_OBJ);
    }

    public function getByAgent($userId)
    {
        $statement = $this->db->prepare('SELECT v.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM visites v
            JOIN biens b ON b.id = v.bien_id
            JOIN users u ON u.id = v.client_id
            WHERE b.agent_id = ? AND b.deleted_at IS NULL
            ORDER BY v.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getAllForAdmin()
    {
        $statement = $this->db->query('SELECT v.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut,
                client.nom AS client_nom, client.prenom AS client_prenom, client.email AS client_email,
                agent.nom AS agent_nom, agent.prenom AS agent_prenom
            FROM visites v
            JOIN biens b ON b.id = v.bien_id
            JOIN users client ON client.id = v.client_id
            JOIN users agent ON agent.id = b.agent_id
            ORDER BY v.id DESC');
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    private function getListFilters($filters, $agentId)
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($filters['q'] !== '') {
            $sql .= ' AND (b.titre LIKE ? OR b.reference LIKE ? OR b.quartier LIKE ? OR client.nom LIKE ? OR client.prenom LIKE ? OR client.email LIKE ?)';
            for ($index = 0; $index < 6; $index++) {
                $params[] = '%' . $filters['q'] . '%';
            }
        }
        if (in_array($filters['statut'], ['EN_ATTENTE', 'CONFIRMEE', 'EFFECTUEE', 'ANNULEE'], true)) {
            $sql .= ' AND v.statut = ?';
            $params[] = $filters['statut'];
        }
        if ($filters['date'] !== '') {
            $sql .= ' AND v.date_visite LIKE ?';
            $params[] = $filters['date'] . '%';
        }
        if ($agentId !== null) {
            $sql .= ' AND b.agent_id = ? AND b.deleted_at IS NULL';
            $params[] = $agentId;
        } elseif ($filters['agent_id'] !== '') {
            $sql .= ' AND b.agent_id = ?';
            $params[] = $filters['agent_id'];
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getListCount($filters, $agentId = null)
    {
        $where = $this->getListFilters($filters, $agentId);
        $statement = $this->db->prepare('SELECT COUNT(*)
            FROM visites v
            JOIN biens b ON b.id = v.bien_id
            JOIN users client ON client.id = v.client_id' . $where['sql']);
        $statement->execute($where['params']);
        return (int) $statement->fetchColumn();
    }

    public function getListPage($filters, $page, $agentId = null)
    {
        $orders = [
            'recent' => 'v.id DESC',
            'date_asc' => 'v.date_visite ASC, v.id DESC',
            'date_desc' => 'v.date_visite DESC, v.id DESC',
        ];
        $order = $orders[$filters['tri']] ?? $orders['recent'];
        $where = $this->getListFilters($filters, $agentId);
        $offset = (max(1, (int) $page) - 1) * 10;
        $statement = $this->db->prepare('SELECT v.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut,
                client.nom AS client_nom, client.prenom AS client_prenom, client.email AS client_email,
                agent.nom AS agent_nom, agent.prenom AS agent_prenom
            FROM visites v
            JOIN biens b ON b.id = v.bien_id
            JOIN users client ON client.id = v.client_id
            JOIN users agent ON agent.id = b.agent_id' . $where['sql'] . ' ORDER BY ' . $order . ' LIMIT 10 OFFSET ' . $offset);
        $statement->execute($where['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getByClient($userId)
    {
        $statement = $this->db->prepare('SELECT v.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM visites v
            JOIN biens b ON b.id = v.bien_id
            JOIN users u ON u.id = v.client_id
            WHERE v.client_id = ?
            ORDER BY v.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getPendingAgent($agentId)
    {
        $statement = $this->db->prepare("SELECT COUNT(*)
            FROM visites v
            JOIN biens b ON b.id = v.bien_id
            WHERE b.agent_id = ? AND b.deleted_at IS NULL AND v.statut = 'EN_ATTENTE'");
        $statement->execute([$agentId]);
        return $statement->fetchColumn();
    }

    public function getPendingForAdmin()
    {
        $statement = $this->db->query("SELECT COUNT(*) FROM visites WHERE statut = 'EN_ATTENTE'");
        return $statement->fetchColumn();
    }

}
