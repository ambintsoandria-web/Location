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

    public function getCatalogue($quartier, $type, $maximum)
    {
        $sql = "SELECT b.*, (SELECT url_photo FROM bien_photos WHERE bien_id = b.id ORDER BY est_principale DESC, id ASC LIMIT 1) AS photo FROM biens b WHERE b.statut = 'DISPONIBLE' AND b.deleted_at IS NULL";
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
                return [];
            }
            $sql .= ' AND b.loyer_mensuel <= ?';
            $params[] = (float) $maximum;
        }
        $statement = $this->db->prepare($sql . ' ORDER BY b.created_at DESC, b.id DESC');
        $statement->execute($params);
        return $statement->fetchAll(\PDO::FETCH_OBJ);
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
        foreach ($photoPaths as $index => $path) {
            (new BienPhoto($this->db))->createPhoto($this->id, $path, $index === 0);
        }
    }

}
