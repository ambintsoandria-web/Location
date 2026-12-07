<?php

if (PHP_SAPI !== 'cli') {
    exit;
}
$ids = [
    '1600585154340-be6161a56a0c', '1600607687939-ce8a6c25118c',
    '1600047509807-ba8f99d2cdde', '1600210492486-724fe5c67fb0',
    '1600566753190-17f0baa2a6c3', '1600607687920-4e2a09cf159d',
    '1484154218962-a197022b5858', '1497366811353-6870744d04b2',
    '1493809842364-78817add7ffb', '1564013799919-ab600027ffc6',
    '1512917774080-9991f1c4c750', '1600596542815-ffad4c1539a9',
];
$directory = __DIR__ . '/../public/uploads/demo';
if (!is_dir($directory)) {
    mkdir($directory, 0755, true);
}
$photos = [];
foreach ($ids as $id) {
    $filename = substr(hash('sha256', $id), 0, 32) . '.jpg';
    $url = 'https://images.unsplash.com/photo-' . $id . '?auto=format&fit=crop&w=1400&q=82&fm=jpg';
    $target = $directory . '/' . $filename;
    if (!is_file($target)) {
        $curl = curl_init($url);
        curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_FOLLOWLOCATION => true]);
        $bytes = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        if ($status !== 200 || !$bytes || substr($bytes, 0, 2) !== "\xff\xd8") {
            throw new RuntimeException('Photo inaccessible : ' . $id . ' ' . curl_error($curl));
        }
        file_put_contents($target, $bytes);
    }
    $photos[] = ['file' => 'uploads/demo/' . $filename, 'source' => $url, 'license' => 'https://unsplash.com/license'];
    echo $filename . PHP_EOL;
}
file_put_contents(__DIR__ . '/../database/demo-photos.json', json_encode($photos, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
