<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/src/bootstrap.php';

$pages = ['login', 'logout', 'tableau', 'prisonniers', 'agents', 'informations', 'plaintes'];
$page  = $_GET['page'] ?? 'tableau';
if (!in_array($page, $pages, true)) {
    $page = 'tableau';
}

if ($page !== 'login') {
    require_admin();
}

$data   = require ROOT . "/src/admin/$page.php";
$titre  = $data['titre'] ?? 'Administration';
$action = $data['vue'] ?? $page;

if ($page === 'login') {
    require ROOT . '/src/views/admin/login.php';
    exit;
}

require ROOT . '/src/views/admin/layout_haut.php';
require ROOT . "/src/views/admin/$action.php";
require ROOT . '/src/views/admin/layout_bas.php';
