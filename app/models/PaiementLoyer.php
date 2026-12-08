<?php
namespace App\Model;
use flight\ActiveRecord;

class PaiementLoyer extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'paiements_loyers');
    }

    public function createLoyer($contrat_id, $montant, $jour_echeance)
    {
        $this->contrat_id = $contrat_id;
        $this->mois_concerne = date('Y-m');
        $this->montant = $montant;
        $this->date_echeance = date('Y-m-') . str_pad((string) $jour_echeance, 2, '0', STR_PAD_LEFT);
        $this->statut = 'EN_ATTENTE';
        $this->insert();
        return $this;
    }

    public function getById($id)
    {
        return $this->find($id);
    }

    public function markPaye($mode_paiement)
    {
        $this->statut = 'PAYE';
        $this->date_paiement = date('Y-m-d H:i:s');
        $this->mode_paiement = $mode_paiement;
        $this->update();
    }

    public function getByAgent($userId)
    {
        $statement = $this->db->prepare('SELECT p.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id
            WHERE c.agent_id = ?
            ORDER BY p.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getAllForAdmin()
    {
        $statement = $this->db->query('SELECT p.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut,
                client.nom AS client_nom, client.prenom AS client_prenom, client.email AS client_email,
                agent.nom AS agent_nom, agent.prenom AS agent_prenom
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users client ON client.id = c.locataire_id
            JOIN users agent ON agent.id = c.agent_id
            ORDER BY p.id DESC');
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getAvailableMonths($agentId = null)
    {
        if ($agentId === null) {
            $statement = $this->db->query('SELECT DISTINCT mois_concerne
                FROM paiements_loyers
                ORDER BY mois_concerne DESC');
        } else {
            $statement = $this->db->prepare('SELECT DISTINCT p.mois_concerne
                FROM paiements_loyers p
                JOIN contrats c ON c.id = p.contrat_id
                WHERE c.agent_id = ?
                ORDER BY p.mois_concerne DESC');
            $statement->execute([$agentId]);
        }
        return $statement->fetchAll(\PDO::FETCH_COLUMN);
    }

    private function getListFilters($filters, $agentId)
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($filters['q'] !== '') {
            $sql .= ' AND (b.titre LIKE ? OR b.reference LIKE ? OR c.numero_bail LIKE ? OR client.nom LIKE ? OR client.prenom LIKE ? OR client.email LIKE ?)';
            for ($index = 0; $index < 6; $index++) {
                $params[] = '%' . $filters['q'] . '%';
            }
        }
        if (in_array($filters['statut'], ['EN_ATTENTE', 'EN_RETARD', 'PAYE'], true)) {
            $sql .= ' AND p.statut = ?';
            $params[] = $filters['statut'];
        }
        if ($agentId !== null) {
            $sql .= ' AND c.agent_id = ?';
            $params[] = $agentId;
        } elseif ($filters['agent_id'] !== '') {
            $sql .= ' AND c.agent_id = ?';
            $params[] = $filters['agent_id'];
        }
        $validMonth = preg_match('/\A(0[1-9]|1[0-2])\z/', $filters['mois']);
        $validYear = preg_match('/\A\d{4}\z/', $filters['annee']);
        if ($validMonth && $validYear) {
            $sql .= ' AND p.mois_concerne = ?';
            $params[] = $filters['annee'] . '-' . $filters['mois'];
        } elseif ($validMonth) {
            $sql .= ' AND p.mois_concerne LIKE ?';
            $params[] = '%-' . $filters['mois'];
        } elseif ($validYear) {
            $sql .= ' AND p.mois_concerne LIKE ?';
            $params[] = $filters['annee'] . '-%';
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getListCount($filters, $agentId = null)
    {
        $where = $this->getListFilters($filters, $agentId);
        $statement = $this->db->prepare('SELECT COUNT(*)
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users client ON client.id = c.locataire_id' . $where['sql']);
        $statement->execute($where['params']);
        return (int) $statement->fetchColumn();
    }

    public function getListPage($filters, $page, $agentId = null)
    {
        $orders = [
            'recent' => 'p.id DESC',
            'due_asc' => 'p.date_echeance ASC, p.id DESC',
            'due_desc' => 'p.date_echeance DESC, p.id DESC',
        ];
        $order = $orders[$filters['tri']] ?? $orders['recent'];
        $where = $this->getListFilters($filters, $agentId);
        $offset = (max(1, (int) $page) - 1) * 10;
        $statement = $this->db->prepare('SELECT p.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut,
                client.nom AS client_nom, client.prenom AS client_prenom, client.email AS client_email,
                agent.nom AS agent_nom, agent.prenom AS agent_prenom
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users client ON client.id = c.locataire_id
            JOIN users agent ON agent.id = c.agent_id' . $where['sql'] . ' ORDER BY ' . $order . ' LIMIT 10 OFFSET ' . $offset);
        $statement->execute($where['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getByClient($userId)
    {
        $statement = $this->db->prepare('SELECT p.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id
            WHERE c.locataire_id = ?
            ORDER BY p.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function refreshRetards()
    {
        $statement = $this->db->prepare("UPDATE paiements_loyers SET statut = 'EN_RETARD' WHERE statut = 'EN_ATTENTE' AND date_echeance < ?");
        $statement->execute([date('Y-m-d')]);
    }

    public function getTotalClient($clientId)
    {
        $statement = $this->db->prepare("SELECT COALESCE(SUM(p.montant), 0)
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            WHERE c.locataire_id = ? AND p.statut != 'PAYE'");
        $statement->execute([$clientId]);
        return $statement->fetchColumn();
    }

    public function getTotalRetardAgent($agentId)
    {
        $statement = $this->db->prepare("SELECT COALESCE(SUM(p.montant), 0)
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            WHERE c.agent_id = ? AND p.statut = 'EN_RETARD'");
        $statement->execute([$agentId]);
        return $statement->fetchColumn();
    }

    public function getTotalRetardForAdmin()
    {
        $statement = $this->db->query("SELECT COALESCE(SUM(montant), 0)
            FROM paiements_loyers
            WHERE statut = 'EN_RETARD'");
        return $statement->fetchColumn();
    }

    public function getMonthlyPaidAmountsForAgent($agentId, $year)
    {
        return $this->getMonthlyPaidAmounts($year, $agentId);
    }

    public function getMonthlyPaidAmountsForAllAgents($year)
    {
        return $this->getMonthlyPaidAmounts($year, null);
    }

    private function getMonthlyPaidAmounts($year, $agentId)
    {
        $start = new \DateTimeImmutable(sprintf('%04d-01-01', $year));
        $end = $start->modify('+1 year');
        $parameters = $agentId === null
            ? [$start->format('Y-m-d'), $end->format('Y-m-d')]
            : [$agentId, $start->format('Y-m-d'), $end->format('Y-m-d')];

        $sql = "SELECT strftime('%Y-%m', p.date_paiement) AS month, SUM(p.montant) AS total
            FROM paiements_loyers p";
        if ($agentId === null) {
            $sql .= ' WHERE p.statut = \'PAYE\'';
        } else {
            $sql .= " JOIN contrats c ON c.id = p.contrat_id
                WHERE c.agent_id = ? AND p.statut = 'PAYE'";
        }
        $sql .= " AND p.date_paiement >= ?
            AND p.date_paiement < ?
            GROUP BY strftime('%Y-%m', p.date_paiement)
            ORDER BY month";

        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);

        $totals = [];
        foreach ($statement->fetchAll(\PDO::FETCH_OBJ) as $row) {
            $totals[$row->month] = (float) $row->total;
        }

        $months = [];
        for ($offset = 0; $offset < 12; $offset++) {
            $month = $start->modify('+' . $offset . ' months');
            $key = $month->format('Y-m');
            $months[] = (object) [
                'month' => $key,
                'total' => $totals[$key] ?? 0.0,
            ];
        }

        return $months;
    }

    public function getTotalRetard(): float
    {
        $statement = $this->db->query("
        SELECT COALESCE(SUM(p.montant), 0)
        FROM paiements_loyers p
        JOIN contrats c ON c.id = p.contrat_id
        WHERE p.statut = 'EN_RETARD'
    ");
        return (float) $statement->fetchColumn();
    }
}
