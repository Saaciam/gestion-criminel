<?php
declare(strict_types=1);

require __DIR__ . '/prisonniers_requete.php';

$id     = (int) ($_GET['id'] ?? 0);
$retour = 'index.php?page=prisonniers';

/* ---------------- Actions (POST) ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = post('action');

    if ($action === 'supprimer') {
        $p = q('SELECT photo_prisonnier FROM prisonnier WHERE matricule_prisonnier = ?', [$id])->fetch();
        if ($p) {
            q('DELETE FROM prisonnier WHERE matricule_prisonnier = ?', [$id]); // casier supprimé en cascade
            delete_upload($p['photo_prisonnier']);
            flash("Le prisonnier n° $id a été supprimé.");
        }
        redirect($retour);
    }

    if ($action === 'ajouter_crime') {
        $crime = post('crime');
        if ($crime !== '') {
            q('INSERT INTO casier (matricule_prisonnier, crime, date_jugement) VALUES (?,?,?)',
              [$id, $crime, valid_date(post('date_jugement'))]);
            flash('Crime ajouté au casier.');
        }
        redirect("$retour&action=fiche&id=$id");
    }

    if ($action === 'supprimer_crime') {
        q('DELETE FROM casier WHERE id = ? AND matricule_prisonnier = ?', [(int) post('id_casier'), $id]);
        flash('Ligne du casier supprimée.');
        redirect("$retour&action=fiche&id=$id");
    }

    if ($action === 'enregistrer') {
        $v = [
            'nom_prisonnier'    => post('nom_prisonnier'),
            'prenom_prisonnier' => post('prenom_prisonnier'),
            'date_nais'         => valid_date(post('date_nais')),
            'id_sexe'           => (int) post('id_sexe'),
            'taille'            => (int) post('taille'),
            'nationalite'       => post('nationalite'),
            'profession'        => post('profession'),
            'date_entree'       => valid_date(post('date_entree')),
            'id_statut'         => (int) post('id_statut'),
        ];
        $erreurs = [];
        if ($v['nom_prisonnier'] === '' || $v['prenom_prisonnier'] === '') $erreurs[] = 'Nom et prénom sont obligatoires.';
        if (!$v['date_nais'])                                             $erreurs[] = 'Date de naissance invalide.';
        if (!isset(ref('sexe')[$v['id_sexe']]))                           $erreurs[] = 'Sexe invalide.';
        if (!isset(ref('statut')[$v['id_statut']]))                       $erreurs[] = 'Statut invalide.';
        if ($v['taille'] < 50 || $v['taille'] > 250)                      $erreurs[] = 'La taille doit être en cm (entre 50 et 250).';
        if ($v['id_statut'] === 3 && !$v['date_entree'])                  $erreurs[] = "Indiquez la date d'entrée en prison.";

        try {
            $photo = upload_image('photo');
        } catch (RuntimeException $ex) {
            $erreurs[] = $ex->getMessage();
            $photo     = null;
        }

        if ($erreurs) {
            flash(implode(' ', $erreurs), 'danger');
            $_SESSION['form_prisonnier'] = $_POST;
            redirect($id ? "$retour&action=fiche&id=$id" : "$retour&action=nouveau");
        }

        if ($id) {
            $ancien = q('SELECT photo_prisonnier FROM prisonnier WHERE matricule_prisonnier = ?', [$id])->fetchColumn();
            $v['photo_prisonnier'] = $photo ?? $ancien;
            $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($v)));
            q("UPDATE prisonnier SET $set WHERE matricule_prisonnier = :id", $v + ['id' => $id]);
            if ($photo) delete_upload($ancien);
            flash('Fiche mise à jour.');
        } else {
            $v['photo_prisonnier'] = $photo ?? '';
            $cols = implode(', ', array_keys($v));
            $vals = ':' . implode(', :', array_keys($v));
            q("INSERT INTO prisonnier ($cols) VALUES ($vals)", $v);
            $id = (int) db()->lastInsertId();
            if (($crime = post('crime')) !== '') {
                q('INSERT INTO casier (matricule_prisonnier, crime, date_jugement) VALUES (?,?,?)',
                  [$id, $crime, valid_date(post('date_jugement'))]);
            }
            flash("Prisonnier enregistré sous le matricule $id.");
        }
        redirect("$retour&action=fiche&id=$id");
    }
}

/* ---------------- Affichage (GET) ---------------- */
$action = $_GET['action'] ?? 'liste';

if ($action === 'fiche' || $action === 'nouveau') {
    $p = $action === 'fiche'
        ? q('SELECT * FROM prisonnier WHERE matricule_prisonnier = ?', [$id])->fetch()
        : null;
    if ($action === 'fiche' && !$p) {
        flash('Prisonnier introuvable.', 'warning');
        redirect($retour);
    }
    // Valeurs ressaisies après une erreur de validation
    if (!empty($_SESSION['form_prisonnier'])) {
        $p = array_merge($p ?? [], $_SESSION['form_prisonnier']);
        unset($_SESSION['form_prisonnier']);
    }
    return [
        'titre'  => $id ? 'Fiche prisonnier' : 'Nouveau prisonnier',
        'vue'    => 'prisonnier_fiche',
        'p'      => $p ?? [],
        'id'     => $id,
        'casier' => $id ? q('SELECT * FROM casier WHERE matricule_prisonnier = ? ORDER BY id', [$id])->fetchAll() : [],
    ];
}

return [
    'titre'       => 'Prison',
    'prisonniers' => rechercher_prisonniers(),
];
