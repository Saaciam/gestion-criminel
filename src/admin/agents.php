<?php
declare(strict_types=1);

$id     = (int) ($_GET['id'] ?? 0);
$retour = 'index.php?page=agents';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = post('action');

    if ($action === 'supprimer') {
        $photo = q('SELECT photo_agent FROM agent WHERE matricule_agent = ?', [$id])->fetchColumn();
        if ($photo !== false) {
            q('DELETE FROM agent WHERE matricule_agent = ?', [$id]);
            delete_upload($photo);
            flash("L'agent n° $id a été supprimé.");
        }
        redirect($retour);
    }

    if ($action === 'enregistrer') {
        $v = [
            'nom_agent'      => post('nom_agent'),
            'prenom_agent'   => post('prenom_agent'),
            'date_nais'      => valid_date(post('date_nais')),
            'id_sexe'        => (int) post('id_sexe'),
            'taille'         => (int) post('taille'),
            'nationalite'    => post('nationalite'),
            'id_grade'       => (int) post('id_grade'),
            'id_departement' => (int) post('id_departement'),
        ];
        $erreurs = [];
        if ($v['nom_agent'] === '' || $v['prenom_agent'] === '') $erreurs[] = 'Nom et prénom sont obligatoires.';
        if (!$v['date_nais'])                                   $erreurs[] = 'Date de naissance invalide.';
        if (!isset(ref('sexe')[$v['id_sexe']]))                 $erreurs[] = 'Sexe invalide.';
        if (!isset(ref('grade')[$v['id_grade']]))               $erreurs[] = 'Grade invalide.';
        if (!isset(ref('departement')[$v['id_departement']]))   $erreurs[] = 'Département invalide.';
        if ($v['taille'] < 140 || $v['taille'] > 230)           $erreurs[] = 'La taille doit être en cm (entre 140 et 230).';
        if ($v['nationalite'] === '')                           $erreurs[] = 'La nationalité est obligatoire.';

        try {
            $photo = upload_image('photo');
        } catch (RuntimeException $ex) {
            $erreurs[] = $ex->getMessage();
            $photo     = null;
        }

        if ($erreurs) {
            flash(implode(' ', $erreurs), 'danger');
            $_SESSION['form_agent'] = $_POST;
            redirect($id ? "$retour&action=fiche&id=$id" : "$retour&action=nouveau");
        }

        if ($id) {
            $ancien = q('SELECT photo_agent FROM agent WHERE matricule_agent = ?', [$id])->fetchColumn();
            $v['photo_agent'] = $photo ?? $ancien;
            $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($v)));
            q("UPDATE agent SET $set WHERE matricule_agent = :id", $v + ['id' => $id]);
            if ($photo) delete_upload($ancien);
            flash('Fiche agent mise à jour.');
        } else {
            $v['photo_agent'] = $photo ?? '';
            $cols = implode(', ', array_keys($v));
            $vals = ':' . implode(', :', array_keys($v));
            q("INSERT INTO agent ($cols) VALUES ($vals)", $v);
            $id = (int) db()->lastInsertId();
            flash("Agent enregistré sous le matricule $id.");
        }
        redirect($retour);
    }
}

$action = $_GET['action'] ?? 'liste';

if ($action === 'fiche' || $action === 'nouveau') {
    $a = $action === 'fiche' ? q('SELECT * FROM agent WHERE matricule_agent = ?', [$id])->fetch() : null;
    if ($action === 'fiche' && !$a) {
        flash('Agent introuvable.', 'warning');
        redirect($retour);
    }
    if (!empty($_SESSION['form_agent'])) {
        $a = array_merge($a ?? [], $_SESSION['form_agent']);
        unset($_SESSION['form_agent']);
    }
    return ['titre' => $id ? 'Fiche agent' : 'Nouvel agent', 'vue' => 'agent_fiche', 'a' => $a ?? [], 'id' => $id];
}

return [
    'titre'  => 'Agents',
    'agents' => q('SELECT a.*, g.libelle_grade, d.libelle_departement, s.libelle_sexe
                     FROM agent a
                     JOIN grade g       ON g.id_grade = a.id_grade
                     JOIN departement d ON d.id_departement = a.id_departement
                     JOIN sexe s        ON s.id_sexe = a.id_sexe
                    ORDER BY a.matricule_agent DESC')->fetchAll(),
];
