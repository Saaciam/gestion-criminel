<?php
declare(strict_types=1);

$info = q('SELECT * FROM information WHERE id_information = ?', [(int) ($_GET['id'] ?? 0)])->fetch();
if (!$info) {
    flash("Cette information n'existe pas ou a été retirée.", 'warning');
    redirect('index.php');
}

return ['titre' => $info['titre'], 'info' => $info];
