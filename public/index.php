<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

$pages = ['accueil', 'wanted', 'plainte', 'information'];
$page  = $_GET['page'] ?? 'accueil';
if (!in_array($page, $pages, true)) {
    http_response_code(404);
    $page = 'accueil';
}

// Les contrôleurs préparent les données et peuvent rediriger (POST).
$data = require ROOT . "/src/public/$page.php";

$titre = $data['titre'] ?? 'Accueil';
require ROOT . '/src/views/public/layout_haut.php';
require ROOT . "/src/views/public/$page.php";
require ROOT . '/src/views/public/layout_bas.php';
