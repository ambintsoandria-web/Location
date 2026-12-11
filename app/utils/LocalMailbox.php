<?php

namespace app\utils;

class LocalMailbox
{
    private function path($userId)
    {
        $directory = getenv('LOCATION_MAIL_STORAGE') ?: dirname(__DIR__, 2) . '/storage/mails';
        return $directory . '/' . (int) $userId . '.json';
    }

    public function save($user, $link)
    {
        $path = $this->path($user->id);
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        $mail = ['email' => $user->pending_email ?: $user->email, 'subject' => 'Vérifiez votre adresse email', 'link' => $link, 'created_at' => date('Y-m-d H:i:s')];
        if (file_put_contents($path, json_encode($mail, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX) === false) {
            throw new \RuntimeException('Impossible d’enregistrer le message local.');
        }
    }

    public function read($userId)
    {
        $path = $this->path($userId);
        return is_file($path) ? json_decode(file_get_contents($path), true) : null;
    }
}
