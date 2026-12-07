<?php
namespace App\Model;
use flight\ActiveRecord;

class BienPhoto extends ActiveRecord
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'bien_photos');
    }

    public function createPhoto($bien_id, $path, $isPrimary = false)
    {
        $this->bien_id = $bien_id;
        $this->url_photo = $path;
        $this->est_principale = $isPrimary ? 1 : 0;
        $this->insert();
        return $this;
    }

    public function getByBienIdList($bien_id)
    {
        return $this->eq('bien_id', $bien_id)->orderBy('est_principale DESC', 'id ASC')->findAll();
    }

    public function addDemoPhotos($bienId, $paths)
    {
        $existing = $this->getByBienIdList($bienId);
        $saved = [];
        foreach ($existing as $photo) {
            $saved[] = $photo->url_photo;
        }
        foreach ($paths as $index => $path) {
            if (!in_array($path, $saved, true)) {
                (new self($this->db))->createPhoto($bienId, $path, !$existing && $index === 0);
            }
        }
        $this->ensurePrimary($bienId);
    }

    public function ensurePrimary($bienId)
    {
        $photos = $this->getByBienIdList($bienId);
        foreach ($photos as $index => $photo) {
            $primary = $index === 0 ? 1 : 0;
            if ((int) $photo->est_principale !== $primary) {
                $photo->est_principale = $primary;
                $photo->update();
            }
        }
    }

    public function deleteForBien($bienId, $photoIds)
    {
        if (!$photoIds) {
            return [];
        }

        $placeholders = implode(', ', array_fill(0, count($photoIds), '?'));
        $params = array_merge([$bienId], $photoIds);
        $statement = $this->db->prepare("SELECT id, url_photo FROM bien_photos WHERE bien_id = ? AND id IN ($placeholders)");
        $statement->execute($params);
        $photos = $statement->fetchAll(\PDO::FETCH_OBJ);
        if (!$photos) {
            return [];
        }

        $ids = array_map(function ($photo) {
            return $photo->id;
        }, $photos);
        $placeholders = implode(', ', array_fill(0, count($ids), '?'));
        $statement = $this->db->prepare("DELETE FROM bien_photos WHERE bien_id = ? AND id IN ($placeholders)");
        $statement->execute(array_merge([$bienId], $ids));

        return array_map(function ($photo) {
            return $photo->url_photo;
        }, $photos);
    }
}
