<?php
namespace App\Model;

use flight\ActiveRecord;

class UserPreference extends ActiveRecord
{
    private $db;
    private const ALLOWED_LANGUES = ['fr', 'mg', 'en'];

    public function __construct($db)
    {
        $this->db = $db;
        parent::__construct($db, 'user_preference');
    }

    public function getByUserId($user_id)
    {
        return $this->eq('user_id', $user_id)->find();
    }

    public function createDefaultForUser($user_id)
    {
        $this->user_id = $user_id;
        return $this->insert();
    }

    public function savePreferences($user_id, $langue, $notification)
    {
        if (!is_string($langue) || !in_array($langue, self::ALLOWED_LANGUES, true)) {
            throw new \InvalidArgumentException('La langue doit être fr, mg ou en.');
        }

        if (!in_array($notification, [true, false, 1, 0, '1', '0'], true)) {
            throw new \InvalidArgumentException('La préférence de notification doit être booléenne.');
        }

        $statement = $this->db->prepare('INSERT INTO user_preference (user_id, langue, notification)
            VALUES (?, ?, ?)
            ON CONFLICT(user_id) DO UPDATE SET
                langue = excluded.langue,
                notification = excluded.notification');
        $statement->execute([$user_id, $langue, (int) $notification]);

        return $this->getByUserId($user_id);
    }
}
