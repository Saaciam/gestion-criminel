<?php
/**
 * Recherche AJAX de prisonniers (utilisée par jQuery dans la page Prison).
 * GET ?q=texte&statut=id  →  JSON
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/src/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if (!current_user()) {
    http_response_code(401);
    echo json_encode(['erreur' => 'Non connecté']);
    exit;
}

require ROOT . '/src/admin/prisonniers_requete.php';

$liste = rechercher_prisonniers((string) ($_GET['q'] ?? ''), (int) ($_GET['statut'] ?? 0));

echo json_encode(['prisonniers' => $liste], JSON_UNESCAPED_UNICODE);
