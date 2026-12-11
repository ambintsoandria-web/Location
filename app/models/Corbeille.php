<?php

namespace App\Model;

class Corbeille
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    private function getDeleted($type, $id)
    {
        if (!in_array($type, ['biens', 'users'], true)) {
            throw new \DomainException('Type non pris en charge.', 400);
        }
        $statement = $this->db->prepare('SELECT id, deleted_at FROM ' . $type . ' WHERE id = ?');
        $statement->execute([$id]);
        $item = $statement->fetch(\PDO::FETCH_OBJ);
        if (!$item) {
            throw new \DomainException('Élément introuvable.', 404);
        }
        if ($item->deleted_at === null) {
            throw new \DomainException('Cet élément n’est pas dans la corbeille.', 409);
        }
        return $item;
    }

    public function restore($type, $id, $actorId)
    {
        $this->db->beginTransaction();
        try {
            $this->getDeleted($type, $id);
            $statement = $this->db->prepare('UPDATE ' . $type . ' SET deleted_at = NULL WHERE id = ?');
            $statement->execute([$id]);
            $action = $type === 'biens' ? 'RESTAURATION_BIEN' : 'RESTAURATION_UTILISATEUR';
            (new AuditLog($this->db))->record($action, $actorId, $id);
            $this->db->commit();
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    public function forceDelete($type, $id, $actorId)
    {
        $this->db->beginTransaction();
        try {
            $this->getDeleted($type, $id);
            if ($type === 'users' && (int) $id === (int) $actorId) {
                throw new \DomainException('Vous ne pouvez pas supprimer votre propre compte.', 409);
            }
            $this->checkRelations($type, $id);
            $statement = $this->db->prepare('DELETE FROM ' . $type . ' WHERE id = ?');
            $statement->execute([$id]);
            $action = $type === 'biens' ? 'SUPPRESSION_BIEN' : 'SUPPRESSION_UTILISATEUR';
            (new AuditLog($this->db))->record($action, $actorId, $id);
            $this->db->commit();
        } catch (\Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }

    private function checkRelations($type, $id)
    {
        if ($type === 'biens') {
            $sql = 'SELECT id FROM contrats WHERE bien_id = ? LIMIT 1';
            $params = [$id];
        } else {
            $sql = 'SELECT id FROM biens WHERE agent_id = ? UNION ALL SELECT id FROM contrats WHERE agent_id = ? OR locataire_id = ? LIMIT 1';
            $params = [$id, $id, $id];
        }
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        if ($statement->fetchColumn() !== false) {
            throw new \DomainException('Des biens ou contrats sont liés à cet élément. Restaurez-le ou conservez-le dans la corbeille.', 409);
        }
    }
}
