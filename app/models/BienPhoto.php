<?php
namespace App\Model;
use flight\ActiveRecord;

class BienPhoto extends ActiveRecord
{

    public function __construct($db)
    {
        parent::__construct($db, 'bien_photos');
    }

    public function createPhoto($bien_id, $url_photo)
    {
        $this->bien_id = $bien_id;
        $this->url_photo = $url_photo;
        $this->est_principale = 1;
        $this->insert();
        return $this;
    }

    public function getByBienIdList($bien_id)
    {
        return $this->eq('bien_id', $bien_id)->orderBy('est_principale DESC', 'id ASC')->findAll();
    }
}
