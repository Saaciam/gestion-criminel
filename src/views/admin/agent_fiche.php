<?php
$a   = $data['a'];
$id  = $data['id'];
$val = fn(string $k) => e($a[$k] ?? '');
?>
<nav class="mb-3"><a href="index.php?page=agents"><i class="fa-solid fa-arrow-left"></i> Retour à la liste</a></nav>
<h1 class="titre-page"><?= $id ? 'Agent n° ' . $id . ' — ' . $val('prenom_agent') . ' ' . $val('nom_agent') : 'Nouvel agent' ?></h1>

<form class="carte" style="max-width:960px" method="post" enctype="multipart/form-data"
      action="index.php?page=agents<?= $id ? '&amp;id=' . $id : '' ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="enregistrer">
    <div class="row g-4">
        <div class="col-md-4 text-center">
            <img id="apercu-photo" class="photo-fiche" src="<?= e(img_url($a['photo_agent'] ?? '', '../', 'assets/img/agent.svg')) ?>" alt="Photo">
            <label class="btn btn-outline-secondary btn-sm mt-2">
                <i class="fa-solid fa-camera"></i> Choisir une photo
                <input type="file" name="photo" accept="image/*" class="d-none" data-apercu="#apercu-photo">
            </label>
        </div>
        <div class="col-md-8">
            <div class="row g-3">
                <div class="col-sm-6"><label class="form-label">Nom *</label>
                    <input class="form-control" name="nom_agent" value="<?= $val('nom_agent') ?>" required></div>
                <div class="col-sm-6"><label class="form-label">Prénom *</label>
                    <input class="form-control" name="prenom_agent" value="<?= $val('prenom_agent') ?>" required></div>
                <div class="col-sm-6"><label class="form-label">Date de naissance *</label>
                    <input type="date" class="form-control" name="date_nais" value="<?= $val('date_nais') ?>" required></div>
                <div class="col-sm-6"><label class="form-label">Sexe *</label>
                    <select class="form-select" name="id_sexe"><?= options(ref('sexe'), $a['id_sexe'] ?? '') ?></select></div>
                <div class="col-sm-6"><label class="form-label">Taille (cm) *</label>
                    <input type="number" min="140" max="230" class="form-control" name="taille" value="<?= $val('taille') ?>" required></div>
                <div class="col-sm-6"><label class="form-label">Nationalité *</label>
                    <input class="form-control" name="nationalite" value="<?= $val('nationalite') ?>" required></div>
                <div class="col-sm-6"><label class="form-label">Grade *</label>
                    <select class="form-select" name="id_grade"><?= options(ref('grade'), $a['id_grade'] ?? '') ?></select></div>
                <div class="col-sm-6"><label class="form-label">Département *</label>
                    <select class="form-select" name="id_departement"><?= options(ref('departement'), $a['id_departement'] ?? '') ?></select></div>
            </div>
        </div>
    </div>
    <div class="text-end mt-4">
        <button class="btn btn-bsn" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= $id ? 'Modifier' : 'Ajouter' ?></button>
    </div>
</form>
