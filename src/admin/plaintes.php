<?php
declare(strict_types=1);

$id     = (int) ($_GET['id'] ?? 0);
$retour = 'index.php?page=plaintes';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (post('action') === 'supprimer') {
        q('DELETE FROM plainte WHERE id_plainte = ?', [$id]);
        flash("La plainte n° $id a été supprimée.");
    }
    redirect($retour);
}

$plainte = null;
if ($id) {
    $plainte = q('SELECT p.*, s.libelle_sexe FROM plainte p JOIN sexe s ON s.id_sexe = p.id_sexe
                   WHERE id_plainte = ?', [$id])->fetch() ?: null;
}

return [
    'titre'    => 'Plaintes',
    'plainte'  => $plainte,
    'plaintes' => q('SELECT id_plainte, nom_plaignant, prenom_plaignant, contact, date_depot,
                            titre_plainte, destinataire_plainte
                       FROM plainte ORDER BY id_plainte DESC')->fetchAll(),
];
