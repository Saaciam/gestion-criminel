<?php
/**
 * Configuration de l'application.
 * Les valeurs peuvent être surchargées par des variables d'environnement
 * ou par un fichier config/config.local.php (non versionné).
 */
$config = [
    'db' => [
        'host'     => getenv('DB_HOST') ?: '127.0.0.1',
        'port'     => getenv('DB_PORT') ?: '3306',
        'name'     => getenv('DB_NAME') ?: 'policebase',
        'user'     => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],
    'app' => [
        'nom'         => 'BSN — Bureau de Sécurité Nationale',
        'upload_max'  => 3 * 1024 * 1024, // 3 Mo
    ],
];

$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}

return $config;
