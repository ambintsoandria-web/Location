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

    public function getMonthlyPaidAmountsForAgent($agentId, $year)
    {
        $start = new \DateTimeImmutable(sprintf('%04d-01-01', $year));
        $end = $start->modify('+1 year');

        $statement = $this->db->prepare("SELECT strftime('%Y-%m', p.date_paiement) AS month, SUM(p.montant) AS total
            FROM paiements_loyers p
            JOIN contrats c ON c.id = p.contrat_id
            WHERE c.agent_id = ?
                AND p.statut = 'PAYE'
                AND p.date_paiement >= ?
                AND p.date_paiement < ?
            GROUP BY strftime('%Y-%m', p.date_paiement)
            ORDER BY month");
        $statement->execute([$agentId, $start->format('Y-m-d'), $end->format('Y-m-d')]);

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
