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

    public function createVisite($bien_id, $client_id, $date_visite, $message_client)
    {
        $this->bien_id = $bien_id;
        $this->client_id = $client_id;
        $this->date_visite = str_replace('T', ' ', $date_visite) . ':00';
        $this->message_client = $message_client;
        $this->statut = 'EN_ATTENTE';
        $this->insert();
        return $this;
    }

    public function markConfirmee()
    {
        $this->statut = 'CONFIRMEE';
        $this->update();
    }

    public function markEffectuee()
    {
        $this->statut = 'EFFECTUEE';
        $this->update();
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

}
