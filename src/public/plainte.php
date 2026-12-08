<?php
declare(strict_types=1);

$champs = ['nom_plaignant', 'prenom_plaignant', 'date_nais', 'id_sexe', 'nationalite',
           'lieu_habitation', 'contact', 'email', 'titre_plainte', 'description', 'destinataire_plainte'];
$valeurs = array_fill_keys($champs, '');
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($champs as $c) {
        $valeurs[$c] = post($c);
    }

    foreach (['nom_plaignant', 'prenom_plaignant', 'nationalite', 'lieu_habitation',
              'contact', 'titre_plainte', 'description'] as $obligatoire) {
        if ($valeurs[$obligatoire] === '') {
            $erreurs[$obligatoire] = 'Champ obligatoire.';
        }
    }
    if (!valid_date($valeurs['date_nais']) || $valeurs['date_nais'] > date('Y-m-d')) {
        $erreurs['date_nais'] = 'Date de naissance invalide.';
    }
    if (!array_key_exists((int) $valeurs['id_sexe'], ref('sexe'))) {
        $erreurs['id_sexe'] = 'Choisissez une valeur.';
    }
    if ($valeurs['email'] !== '' && !filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'Adresse e-mail invalide.';
    }
    if (!preg_match('/^[0-9 +().-]{6,20}$/', $valeurs['contact'])) {
        $erreurs['contact'] = 'Numéro de téléphone invalide.';
    }

    if (!$erreurs) {
        q('INSERT INTO plainte (nom_plaignant, prenom_plaignant, date_nais, id_sexe, nationalite,
                               lieu_habitation, contact, email, date_depot, titre_plainte,
                               description, destinataire_plainte)
           VALUES (?,?,?,?,?,?,?,?,CURDATE(),?,?,?)', [
            $valeurs['nom_plaignant'], $valeurs['prenom_plaignant'], $valeurs['date_nais'],
            (int) $valeurs['id_sexe'], $valeurs['nationalite'], $valeurs['lieu_habitation'],
            $valeurs['contact'], $valeurs['email'], $valeurs['titre_plainte'],
            $valeurs['description'], $valeurs['destinataire_plainte'] ?: 'Inconnu',
        ]);
        $num = db()->lastInsertId();
        flash("Votre plainte a bien été enregistrée sous le numéro $num. Un agent vous contactera sous 72 heures.");
        redirect('index.php?page=plainte');
    }
}

return ['titre' => 'Plaintes', 'valeurs' => $valeurs, 'erreurs' => $erreurs];
