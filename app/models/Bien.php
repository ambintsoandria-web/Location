<?php
namespace App\Model;
use flight\ActiveRecord;

class Bien extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'biens');
    }

    public function getBiensAgent($agent_id)
    {
        return $this->eq('agent_id', $agent_id)->isNull('deleted_at')->orderBy('id DESC')->findAll();
    }
    public function getBiensAdmin()
    {
        return $this->findAll();
    }

    public function getAllForAdmin()
    {
        $statement = $this->db->query('SELECT b.*, u.nom AS agent_nom, u.prenom AS agent_prenom
            FROM biens b
            JOIN users u ON u.id = b.agent_id
            ORDER BY b.id DESC');
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    private function getListFilters($filters, $agentId)
    {
        $sql = ' WHERE 1 = 1';
        $params = [];
        if ($filters['q'] !== '') {
            $sql .= ' AND (b.titre LIKE ? OR b.reference LIKE ? OR b.quartier LIKE ? OR b.adresse LIKE ?)';
            for ($index = 0; $index < 4; $index++) {
                $params[] = '%' . $filters['q'] . '%';
            }
        }
        if (in_array($filters['statut'], ['DISPONIBLE', 'LOUE', 'MAINTENANCE'], true)) {
            $sql .= ' AND b.statut = ?';
            $params[] = $filters['statut'];
        }
        if ($filters['type_bien'] !== '') {
            $sql .= ' AND b.type_bien = ?';
            $params[] = $filters['type_bien'];
        }
        if ($agentId !== null) {
            $sql .= ' AND b.agent_id = ? AND b.deleted_at IS NULL';
            $params[] = $agentId;
        } elseif ($filters['agent_id'] !== '') {
            $sql .= ' AND b.agent_id = ?';
            $params[] = $filters['agent_id'];
        }
        if ($agentId === null && $filters['etat'] === 'actif') {
            $sql .= ' AND b.deleted_at IS NULL';
        } elseif ($agentId === null && $filters['etat'] === 'archive') {
            $sql .= ' AND b.deleted_at IS NOT NULL';
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getListCount($filters, $agentId = null)
    {
        $where = $this->getListFilters($filters, $agentId);
        $statement = $this->db->prepare('SELECT COUNT(*) FROM biens b' . $where['sql']);
        $statement->execute($where['params']);
        return (int) $statement->fetchColumn();
    }

    public function getListPage($filters, $page, $agentId = null)
    {
        $orders = [
            'recent' => 'b.id DESC',
            'loyer_asc' => 'b.loyer_mensuel ASC, b.id DESC',
            'loyer_desc' => 'b.loyer_mensuel DESC, b.id DESC',
        ];
        $order = $orders[$filters['tri']] ?? $orders['recent'];
        $where = $this->getListFilters($filters, $agentId);
        $offset = (max(1, (int) $page) - 1) * 10;
        $statement = $this->db->prepare('SELECT b.*, u.nom AS agent_nom, u.prenom AS agent_prenom
            FROM biens b
            JOIN users u ON u.id = b.agent_id' . $where['sql'] . ' ORDER BY ' . $order . ' LIMIT 10 OFFSET ' . $offset);
        $statement->execute($where['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getById($id)
    {
        return $this->find($id);
    }

    public function getBienAgent($agent_id, $id)
    {
        return $this->eq('agent_id', $agent_id)->isNull('deleted_at')->find($id);
    }

    public function createBien($agentId, $data)
    {
        $this->agent_id = $agentId;
        $this->reference = 'BIEN-' . strtoupper(bin2hex(random_bytes(5)));
        $this->setDetails($data);
        $this->statut = 'DISPONIBLE';
        $this->insert();
        return $this;
    }

    public function updateDetails($data, $photoPaths = [], $removePhotoIds = [])
    {
        $db = $this->db;
        $db->beginTransaction();
        try {
            $removedPhotoPaths = (new BienPhoto($db))->deleteForBien($this->id, $removePhotoIds);
            $this->setDetails($data);
            $this->update();
            $this->insertPhotos($photoPaths);
            (new BienPhoto($db))->ensurePrimary($this->id);
            $db->commit();
            return $removedPhotoPaths;
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }

    private function setDetails($data)
    {
        $this->titre = $data['titre'];
        $this->description = $data['description'];
        $this->type_bien = $data['type_bien'];
        $this->quartier = $data['quartier'];
        $this->adresse = $data['adresse'];
        $this->surface_m2 = (float) $data['surface_m2'];
        $this->nb_pieces = (int) $data['nb_pieces'];
        $this->meuble = $data['meuble'] === '1' ? 1 : 0;
        $this->loyer_mensuel = (float) $data['loyer_mensuel'];
        $this->caution = (float) $data['caution'];
    }

    public function markLoue()
    {
        $this->statut = 'LOUE';
        $this->update();
        return $this;
    }

    public function createDemoBien($agentId, $reference, $data)
    {
        $existing = $this->eq('reference', $reference)->find();
        if ($existing->id) {
            return $existing;
        }
        $this->createBien($agentId, $data);
        $this->reference = $reference;
        return $this->update();
    }

    public function getDisponible($id)
    {
        return $this->eq('statut', 'DISPONIBLE')->isNull('deleted_at')->find($id);
    }
    public function getDeletedBiens()
    {
        return $this->isNotNull('deleted_at')->findAll();
    }

    private function getFiltresCatalogue($quartier, $type, $maximum, $recherche)
    {
        $sql = " WHERE b.statut = 'DISPONIBLE' AND b.deleted_at IS NULL";
        $params = [];
        if ($quartier !== '') {
            $sql .= ' AND b.quartier = ?';
            $params[] = $quartier;
        }
        if ($type !== '') {
            $sql .= ' AND b.type_bien = ?';
            $params[] = $type;
        }
        if ($maximum !== '') {
            if (!valid_amount($maximum, true)) {
                $sql .= ' AND 1 = 0';
            } else {
                $sql .= ' AND b.loyer_mensuel <= ?';
                $params[] = (float) $maximum;
            }
        }
        if ($recherche !== '') {
            $sql .= ' AND (b.titre LIKE ? OR b.quartier LIKE ? OR b.reference LIKE ?)';
            $params[] = '%' . $recherche . '%';
            $params[] = '%' . $recherche . '%';
            $params[] = '%' . $recherche . '%';
        }
        return ['sql' => $sql, 'params' => $params];
    }

    public function getNombreCatalogue($quartier, $type, $maximum, $recherche = '')
    {
        $filters = $this->getFiltresCatalogue($quartier, $type, $maximum, $recherche);
        $statement = $this->db->prepare('SELECT COUNT(*) FROM biens b' . $filters['sql']);
        $statement->execute($filters['params']);
        return (int) $statement->fetchColumn();
    }

    public function getCatalogue($quartier, $type, $maximum, $recherche = '', $tri = 'recent', $page = 1)
    {
        $orders = ['recent' => 'b.created_at DESC, b.id DESC', 'loyer_asc' => 'b.loyer_mensuel ASC, b.id DESC', 'loyer_desc' => 'b.loyer_mensuel DESC, b.id DESC', 'surface' => 'b.surface_m2 DESC, b.id DESC'];
        $order = $orders[$tri] ?? $orders['recent'];
        $filters = $this->getFiltresCatalogue($quartier, $type, $maximum, $recherche);
        $sql = 'SELECT b.*,
            (SELECT url_photo FROM bien_photos WHERE bien_id = b.id ORDER BY est_principale DESC, id ASC LIMIT 1) AS photo,
            (SELECT COUNT(*) FROM bien_photos WHERE bien_id = b.id) AS photo_count
            FROM biens b';
        $offset = (max(1, (int) $page) - 1) * 6;
        $statement = $this->db->prepare($sql . $filters['sql'] . ' ORDER BY ' . $order . ' LIMIT 6 OFFSET ' . $offset);
        $statement->execute($filters['params']);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getRepartitionAgent($agentId)
    {
        $statement = $this->db->prepare('SELECT statut, COUNT(*) AS total 
        FROM biens WHERE agent_id = ?   
        AND deleted_at IS NULL GROUP BY statut ORDER BY statut');
        $statement->execute([$agentId]);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }
    public function getChartAdmin()
    {
        $statement = $this->db->query("SELECT statut, COUNT(*) AS total 
        FROM biens WHERE deleted_at IS NULL GROUP BY statut ORDER BY statut");
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getRepartitionForAdmin()
    {
        $statement = $this->db->query('SELECT statut, COUNT(*) AS total
            FROM biens
            GROUP BY statut
            ORDER BY statut');
        return $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getByReference($reference)
    {
        return $this->eq('reference', $reference)->find();
    }

    public function supprimer($actorId = null)
    {
        $this->db->beginTransaction();
        try {
            $contrat = (new Contrat($this->db))->getActifBien($this->id);
            if ($contrat->id) {
                throw new \DomainException('Un contrat actif est lié à ce bien.', 409);
            }
            $this->deleted_at = date('Y-m-d H:i:s');
            $this->update();
            (new AuditLog($this->db))->record('ARCHIVAGE_BIEN', $actorId, $this->id);
            $this->db->commit();
            return $this;
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function supprimerDefinitivement($adminId)
    {
        $this->db->beginTransaction();
        try {
            $contrat = (new Contrat($this->db))->eq('bien_id', $this->id)->find();
            if ($this->statut === 'LOUE' || $contrat->id) {
                throw new \DomainException('Ce bien est loué ou possède des contrats. Vous pouvez seulement l’archiver.', 409);
            }
            $id = $this->id;
            $this->delete();
            (new AuditLog($this->db))->record('SUPPRESSION_BIEN', $adminId, $id);
            $this->db->commit();
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function getQuartiers()
    {
        $statement = $this->db->query("SELECT DISTINCT quartier
            FROM biens
            WHERE statut = 'DISPONIBLE' AND deleted_at IS NULL
            ORDER BY quartier");
        return $statement->fetchAll(\PDO::FETCH_COLUMN);
    }

    public function publier($agentId, $data, $photoPaths = [])
    {
        $db = $this->db;
        $db->beginTransaction();
        try {
            $bien = $this->createBien($agentId, $data);
            $bien->insertPhotos($photoPaths);
            $db->commit();
        } catch (\Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }

    private function insertPhotos($photoPaths)
    {
        $hasPhotos = !empty((new BienPhoto($this->db))->getByBienIdList($this->id));
        foreach ($photoPaths as $index => $path) {
            (new BienPhoto($this->db))->createPhoto($this->id, $path, !$hasPhotos && $index === 0);
        }
    }

}
