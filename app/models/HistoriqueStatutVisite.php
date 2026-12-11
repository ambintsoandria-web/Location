<?php
namespace App\Model;
use flight\ActiveRecord;

class HistoriqueStatutVisite extends ActiveRecord
{
    private $db;
    private $ALLOWED_STATUTS = [
        'EN_ATTENTE' => ['CONFIRMEE', 'ANNULEE'],
        'CONFIRMEE' => ['EFFECTUEE'],
        'ANNULEE' => [],
        'EFFECTUEE' => [],
    ];

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'historiques_statut_visite');
    }

    public function saveStatutUpdate($visite_id, $utilisateur_id, $nouveau_statut)
    {
        $ownsTransaction = !$this->db->inTransaction();
        if ($ownsTransaction) {
            $this->db->beginTransaction();
        }

        try {
            $statement = $this->db->prepare('SELECT statut FROM visites WHERE id = ?');
            $statement->execute([$visite_id]);
            $ancien_statut = $statement->fetchColumn();

            if ($ancien_statut === false && $nouveau_statut != 'EN_ATTENTE') {
                throw new \DomainException('Visite introuvable.', 404);
            }

            if (
                !is_string($nouveau_statut)
                || !in_array($nouveau_statut, $this->ALLOWED_STATUTS[$ancien_statut] ?? [], true)
            ) {
                throw new \DomainException('Cette transition de statut n’est pas autorisée.', 409);
            }

            $statement = $this->db->prepare('UPDATE visites SET statut = ? WHERE id = ? AND statut = ?');
            $statement->execute([$nouveau_statut, $visite_id, $ancien_statut]);

            $this->visite_id = $visite_id;
            $this->ancien_statut = $ancien_statut;
            $this->nouveau_statut = $nouveau_statut;
            $this->utilisateur_id = $utilisateur_id;
            $this->insert();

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

    public function getByVisiteId($visite_id)
    {
        $statement = $this->db->prepare('SELECT h.*, u.nom AS utilisateur_nom, u.prenom AS utilisateur_prenom
            FROM historiques_statut_visite h
            LEFT JOIN users u ON u.id = h.utilisateur_id
            WHERE h.visite_id = ?
            ORDER BY h.date_changement ASC, h.id ASC');
        $statement->execute([$visite_id]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }
}
