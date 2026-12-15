<?php
namespace App\Model;
use Flight;
use flight\ActiveRecord;
use PDO;

class Contrat extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'contrats');
    }
    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        $pdo = Flight::db();
        $sql = "SELECT * FROM contrats";
        $params = [];

        if ($statut !== null && $statut !== '') {
            $sql .= " WHERE statut = ?";
            $params[] = strtoupper($statut);
        }

        if ($limite !== null) {
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = $limite;
            $params[] = $decalage;
        }

        return $pdo->fetchAll($sql, $params);
    }

    public static function compter(?string $statut = null): int
    {
        $pdo = Flight::db();
        if ($statut !== null && $statut !== '') {
            return (int) $pdo->fetchRow("SELECT COUNT(*) AS n FROM contrats WHERE statut = ?", [strtoupper($statut)])['n'];
        }
        return (int) $pdo->fetchRow("SELECT COUNT(*) AS n FROM contrats")['n'];
    }
    public static function trouver(int $id)
    {
        $DBH = Flight::db();
        $stmt = $DBH->prepare("SELECT * FROM contrats WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function modifier(int $id, array $data): bool
    {
        $DBH = Flight::db();
        $stmt = $DBH->prepare("UPDATE contrats SET numero_bail = ?, bien_id = ?, locataire_id = ?, agent_id = ?, date_debut = ?, jour_echeance = ?, loyer_fixe = ?, caution_versee = ?, statut = ? WHERE id = ?");
        $stmt->execute([
            $data['numero_bail'] ?? null,
            $data['bien_id'] ?? null,
            $data['locataire_id'] ?? null,
            $data['agent_id'] ?? null,
            $data['date_debut'] ?? null,
            $data['jour_echeance'] ?? 5,
            $data['loyer_fixe'] ?? null,
            $data['caution_versee'] ?? 0,
            $data['statut'] ?? 'ACTIF',
            $id
        ]);

        return $stmt->rowCount() > 0;
    }
    public static function supprimer(int $id): bool
    {
        $DBH = Flight::db();
        $stmt = $DBH->prepare("DELETE FROM contrats WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public static function valider(array $data): array
    {
        $erreurs = [];

        if (!isset($data['bien_id'])) {
            $erreurs['bien_id'] = 'obligatoire';
        } else {
            $stmt = Flight::db()->prepare("SELECT 1 FROM biens WHERE id = ? LIMIT 1");
            $stmt->execute([$data['bien_id']]);
            $exists = (bool) $stmt->fetchColumn();
            if (!$exists) {
                $erreurs['bien_id'] = 'inexistant';
            }
        }

        if (!isset($data['locataire_id'])) {
            $erreurs['locataire_id'] = 'obligatoire';
        } else {
            $stmt = Flight::db()->prepare("SELECT 1 FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$data['locataire_id']]);
            $exists = (bool) $stmt->fetchColumn();
            if (!$exists) {
                $erreurs['locataire_id'] = 'inexistant';
            }
        }

        if (!isset($data['agent_id'])) {
            $erreurs['agent_id'] = 'obligatoire';
        } else {
            $stmt = Flight::db()->prepare("SELECT 1 FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$data['agent_id']]);
            $exists = (bool) $stmt->fetchColumn();
            if (!$exists) {
                $erreurs['agent_id'] = 'inexistant';
            }
        }

        if (!isset($data['date_debut'])) {
            $erreurs['date_debut'] = 'obligatoire';
        } else if (!valid_date($data['date_debut'])) {
            $erreurs['date_debut'] = 'format invalide';
        }

        if (isset($data['date_fin'])) {
            if (!valid_date($data['date_fin'])) {
                $erreurs['date_fin'] = 'format invalide';
            }
            else if ($data['date_debut'] >= $data['date_fin']) {
                $erreurs['date_fin'] = 'doit être après date_debut';
            }
        }

        if (isset($data['jour_echeance']) && is_int($data['jour_echeance']) && !(1 <= $data['jour_echeance'] && $data['jour_echeance'] <= 28)) {
            $erreurs['jour_echeance'] = 'nombre entre 1 et 28 attendu';
        }

        if (!isset($data['loyer_fixe']) || !valid_amount($data['loyer_fixe'])) {
            $erreurs['loyer_fixe'] = 'entier positif attendu';
        }

        if (isset($data['caution_versee']) && !valid_amount($data['caution_versee'], true)) {
            $erreurs['caution_versee'] = 'entier positif attendu';
        }

        if (isset($data['statut']) && !in_array($data['statut'], ['ACTIF', 'TERMINE', 'RESILIE'])) {
            $erreurs['caution_versee'] = 'invalide';
        }

        return $erreurs;
    }

    public function getActifBien($bien_id)
    {
        return $this->eq('bien_id', $bien_id)->eq('statut', 'ACTIF')->find();
    }

    public function getActifClient($locataire_id)
    {
        return $this->eq('locataire_id', $locataire_id)->eq('statut', 'ACTIF')->find();
    }

    public function getByAgentId($agent_id, $id)
    {
        return $this->eq('agent_id', $agent_id)->find($id);
    }

    public function createContrat($bien_id, $locataire_id, $agent_id, $date_debut, $jour_echeance, $loyer_fixe, $caution_versee)
    {
        $this->numero_bail = 'BAIL-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(5)));
        $this->bien_id = $bien_id;
        $this->locataire_id = $locataire_id;
        $this->agent_id = $agent_id;
        $this->date_debut = $date_debut;
        $this->jour_echeance = (int) $jour_echeance;
        $this->loyer_fixe = (float) $loyer_fixe;
        $this->caution_versee = (float) $caution_versee;
        $this->statut = 'ACTIF';
        $this->insert();
        return $this;
    }

    public function getByLocataireId($locataire_id, $id)
    {
        return $this->eq('locataire_id', $locataire_id)->find($id);
    }

    public function getContratActifClient($locataire_id, $id)
    {
        return $this->eq('locataire_id', $locataire_id)->eq('statut', 'ACTIF')->find($id);
    }

    public function getByAgent($userId)
    {
        $statement = $this->db->prepare('SELECT c.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM contrats c
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id
            WHERE c.agent_id = ?
            ORDER BY c.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getAllForAdmin()
    {
        $statement = $this->db->query('SELECT c.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut,
                client.nom AS client_nom, client.prenom AS client_prenom, client.email AS client_email,
                agent.nom AS agent_nom, agent.prenom AS agent_prenom
            FROM contrats c
            JOIN biens b ON b.id = c.bien_id
            JOIN users client ON client.id = c.locataire_id
            JOIN users agent ON agent.id = c.agent_id
            ORDER BY c.id DESC');
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    private function getListFilters($filters, $agentId)
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($filters['q'] !== '') {
            $sql .= ' AND (c.numero_bail LIKE ? OR b.titre LIKE ? OR b.reference LIKE ? OR client.nom LIKE ? OR client.prenom LIKE ? OR client.email LIKE ?)';
            for ($index = 0; $index < 6; $index++) {
                $params[] = '%' . $filters['q'] . '%';
            }
        }
        if (in_array($filters['statut'], ['ACTIF', 'TERMINE', 'RESILIE'], true)) {
            $sql .= ' AND c.statut = ?';
            $params[] = $filters['statut'];
        }
        if ($agentId !== null) {
            $sql .= ' AND c.agent_id = ?';
            $params[] = $agentId;
        } elseif ($filters['agent_id'] !== '') {
            $sql .= ' AND c.agent_id = ?';
            $params[] = $filters['agent_id'];
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getListCount($filters, $agentId = null)
    {
        $where = $this->getListFilters($filters, $agentId);
        $statement = $this->db->prepare('SELECT COUNT(*)
            FROM contrats c
            JOIN biens b ON b.id = c.bien_id
            JOIN users client ON client.id = c.locataire_id' . $where['sql']);
        $statement->execute($where['params']);
        return (int) $statement->fetchColumn();
    }

    public function getListPage($filters, $page, $agentId = null)
    {
        $orders = [
            'recent' => 'c.id DESC',
            'date_asc' => 'c.date_debut ASC, c.id DESC',
            'date_desc' => 'c.date_debut DESC, c.id DESC',
        ];
        $order = $orders[$filters['tri']] ?? $orders['recent'];
        $where = $this->getListFilters($filters, $agentId);
        $offset = (max(1, (int) $page) - 1) * 10;
        $statement = $this->db->prepare('SELECT c.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut,
                client.nom AS client_nom, client.prenom AS client_prenom, client.email AS client_email,
                agent.nom AS agent_nom, agent.prenom AS agent_prenom
            FROM contrats c
            JOIN biens b ON b.id = c.bien_id
            JOIN users client ON client.id = c.locataire_id
            JOIN users agent ON agent.id = c.agent_id' . $where['sql'] . ' ORDER BY ' . $order . ' LIMIT 10 OFFSET ' . $offset);
        $statement->execute($where['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getByClient($userId)
    {
        $statement = $this->db->prepare('SELECT c.*, b.titre AS bien_titre, b.quartier AS bien_quartier, b.statut AS bien_statut, u.nom AS client_nom, u.prenom AS client_prenom, u.email AS client_email
            FROM contrats c
            JOIN biens b ON b.id = c.bien_id
            JOIN users u ON u.id = c.locataire_id
            WHERE c.locataire_id = ?
            ORDER BY c.id DESC');
        $statement->execute([$userId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function creerDepuisVisite($id, $agentId, $date_debut, $jour_echeance, $loyer_fixe, $caution_versee)
    {
        $db = $this->db;
        $db->beginTransaction();
        try {
            $data = $this->getVisiteConfirmee($id, $agentId);
            $bien = $data['bien'];
            $visite = $data['visite'];
            $existingBien = (new Contrat($db))->getActifBien($bien->id);
            $existingClient = (new Contrat($db))->getActifClient($visite->client_id);
            if ($existingBien->id || $existingClient->id) {
                throw new \DomainException('Le bien ou le client possède déjà un contrat actif.', 409);
            }
            $contrat = new Contrat($db);
            $contrat->createContrat($bien->id, $visite->client_id, $agentId, $date_debut, $jour_echeance, $loyer_fixe, $caution_versee);

            $bien->markLoue();

            $loyer = new PaiementLoyer($db);
            $loyer->createLoyer($contrat->id, $contrat->loyer_fixe, $contrat->jour_echeance);

            $visite->markEffectuee($agentId);
            $db->commit();
        } catch (\Throwable $error) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $error;
        }
    }

    private function getVisiteConfirmee($id, $agentId)
    {
        $visite = (new Visite($this->db))->getById($id);
        if (!$visite->id) {
            throw new \DomainException('Visite introuvable.', 404);
        }
        $bien = (new Bien($this->db))->getBienAgent($agentId, $visite->bien_id);
        if (!$bien->id) {
            throw new \DomainException('Ce bien ne vous appartient pas.', 403);
        }
        if ($visite->statut !== 'CONFIRMEE' || $bien->statut !== 'DISPONIBLE') {
            throw new \DomainException('Cette visite ne permet plus de créer un bail.', 409);
        }
        $client = (new User($this->db))->getClientActif($visite->client_id);
        if (!$client->id) {
            throw new \DomainException('Ce client est indisponible.', 409);
        }
        return ['visite' => $visite, 'bien' => $bien];
    }

}
