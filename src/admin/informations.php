<?php
declare(strict_types=1);

$id     = (int) ($_GET['id'] ?? 0);
$retour = 'index.php?page=informations';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = post('action');

    if ($action === 'supprimer') {
        $img = q('SELECT image_info FROM information WHERE id_information = ?', [$id])->fetchColumn();
        if ($img !== false) {
            q('DELETE FROM information WHERE id_information = ?', [$id]);
            delete_upload($img);
            flash('Information supprimée.');
        }
        redirect($retour);
    }

    if ($action === 'enregistrer') {
        $v = [
            'titre'            => post('titre'),
            'date_information' => valid_date(post('date_information')),
            'contenu'          => post('contenu'),
        ];
        $erreurs = [];
        if ($v['titre'] === '')      $erreurs[] = 'Le titre est obligatoire.';
        if (!$v['date_information']) $erreurs[] = 'Date invalide.';
        if ($v['contenu'] === '')    $erreurs[] = 'Le contenu est obligatoire.';

        try {
            $img = upload_image('image_info');
        } catch (RuntimeException $ex) {
            $erreurs[] = $ex->getMessage();
            $img       = null;
        }

        if ($erreurs) {
            flash(implode(' ', $erreurs), 'danger');
            $_SESSION['form_info'] = $_POST;
            redirect($id ? "$retour&action=fiche&id=$id" : "$retour&action=nouveau");
        }

        if ($id) {
            $ancien = q('SELECT image_info FROM information WHERE id_information = ?', [$id])->fetchColumn();
            if (post('retirer_image') === '1') {
                $v['image_info'] = $img ?? '';
                delete_upload($ancien);
            } else {
                $v['image_info'] = $img ?? $ancien;
                if ($img) delete_upload($ancien);
            }
            q('UPDATE information SET titre = :titre, date_information = :date_information,
                                      contenu = :contenu, image_info = :image_info
                WHERE id_information = :id', $v + ['id' => $id]);
            flash('Information mise à jour.');
        } else {
            $v['image_info'] = $img ?? '';
            q('INSERT INTO information (titre, date_information, contenu, image_info)
               VALUES (:titre, :date_information, :contenu, :image_info)', $v);
            flash('Information publiée sur le site.');
        }
        redirect($retour);
    }
}

$action = $_GET['action'] ?? 'liste';

if ($action === 'fiche' || $action === 'nouveau') {
    $i = $action === 'fiche' ? q('SELECT * FROM information WHERE id_information = ?', [$id])->fetch() : null;
    if ($action === 'fiche' && !$i) {
        flash('Information introuvable.', 'warning');
        redirect($retour);
    }
    if (!empty($_SESSION['form_info'])) {
        $i = array_merge($i ?? [], $_SESSION['form_info']);
        unset($_SESSION['form_info']);
    }
    return ['titre' => $id ? "Modifier l'information" : "Ajout d'information", 'vue' => 'information_fiche',
            'i' => $i ?? ['date_information' => date('Y-m-d')], 'id' => $id];
}

return [
    'titre'        => 'Liste des informations',
    'informations' => q('SELECT * FROM information ORDER BY date_information DESC, id_information DESC')->fetchAll(),
];
