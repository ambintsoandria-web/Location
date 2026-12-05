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
