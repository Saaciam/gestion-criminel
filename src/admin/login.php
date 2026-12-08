<?php
declare(strict_types=1);

if (current_user()) {
    redirect('index.php');
}

$erreur      = null;
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $identifiant = post('identifiant');
    $u = q('SELECT * FROM utilisateur WHERE identifiant = ?', [$identifiant])->fetch();

    if ($u && password_verify(post('mot_de_passe'), $u['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'  => (int) $u['id_utilisateur'],
            'nom' => $u['nom_complet'],
        ];
        redirect('index.php');
    }
    $erreur = 'Identifiant ou mot de passe incorrect.';
}

return ['titre' => 'Connexion', 'erreur' => $erreur, 'identifiant' => $identifiant];
