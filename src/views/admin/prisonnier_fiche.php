<?php
$p  = $data['p'];
$id = $data['id'];
$val = fn(string $k) => e($p[$k] ?? '');
?>
<nav class="mb-3"><a href="index.php?page=prisonniers"><i class="fa-solid fa-arrow-left"></i> Retour à la liste</a></nav>
<h1 class="titre-page"><?= $id ? 'Fiche n° ' . $id . ' — ' . $val('prenom_prisonnier') . ' ' . $val('nom_prisonnier') : 'Nouveau prisonnier' ?></h1>

<div class="row g-4">
    <div class="col-xl-8">
        <form class="carte" method="post" enctype="multipart/form-data"
              action="index.php?page=prisonniers<?= $id ? '&amp;id=' . $id : '' ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="enregistrer">
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <img id="apercu-photo" class="photo-fiche" src="<?= e(img_url($p['photo_prisonnier'] ?? '', '../')) ?>" alt="Photo">
                    <label class="btn btn-outline-secondary btn-sm mt-2">
                        <i class="fa-solid fa-camera"></i> Choisir une photo
                        <input type="file" name="photo" accept="image/*" class="d-none" data-apercu="#apercu-photo">
                    </label>
                    <div class="form-text">JPG, PNG, WEBP — 3 Mo max.</div>
                </div>
                <div class="col-md-8">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label">Nom *</label>
                            <input class="form-control" name="nom_prisonnier" value="<?= $val('nom_prisonnier') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Prénom *</label>
                            <input class="form-control" name="prenom_prisonnier" value="<?= $val('prenom_prisonnier') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Date de naissance *</label>
                            <input type="date" class="form-control" name="date_nais" value="<?= $val('date_nais') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Sexe *</label>
                            <select class="form-select" name="id_sexe" required><?= options(ref('sexe'), $p['id_sexe'] ?? '') ?></select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Nationalité</label>
                            <input class="form-control" name="nationalite" value="<?= $val('nationalite') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Taille (cm) *</label>
                            <input type="number" min="50" max="250" class="form-control" name="taille" value="<?= $val('taille') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Profession</label>
                            <input class="form-control" name="profession" value="<?= $val('profession') ?>">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Statut *</label>
                            <select class="form-select" name="id_statut" required><?= options(ref('statut'), $p['id_statut'] ?? 1) ?></select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Date d'entrée en prison</label>
                            <input type="date" class="form-control" name="date_entree" value="<?= $val('date_entree') ?>">
                            <div class="form-text">Obligatoire si le statut est « En prison ».</div>
                        </div>
                        <?php if (!$id): ?>
                            <div class="col-sm-6">
                                <label class="form-label">Crime</label>
                                <input class="form-control" name="crime" value="<?= $val('crime') ?>" placeholder="Ex. : vol à main armée">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label">Date du jugement</label>
                                <input type="date" class="form-control" name="date_jugement" value="<?= $val('date_jugement') ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
                <button class="btn btn-bsn" type="submit"><i class="fa-solid fa-floppy-disk"></i> <?= $id ? 'Modifier' : 'Ajouter' ?></button>
            </div>
        </form>
        <?php if ($id): ?>
            <div class="text-end mt-2">
                <?php
                $url_supp     = 'index.php?page=prisonniers&id=' . $id;
                $message_supp = 'Supprimer définitivement cette fiche et tout son casier ?';
                $libelle_supp = 'Supprimer la fiche';
                require __DIR__ . '/_supprimer.php';
                ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($id): ?>
        <div class="col-xl-4">
            <div class="carte">
                <h2><i class="fa-solid fa-folder-open"></i> Casier judiciaire</h2>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($data['casier'] as $c): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <strong><?= e($c['crime']) ?></strong>
                                <div class="small text-muted">Jugement : <?= date_fr($c['date_jugement']) ?></div>
                            </div>
                            <form method="post" action="index.php?page=prisonniers&amp;id=<?= $id ?>" data-confirm="Retirer ce crime du casier ?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="supprimer_crime">
                                <input type="hidden" name="id_casier" value="<?= (int) $c['id'] ?>">
                                <button class="btn btn-sm btn-link text-danger" title="Retirer"><i class="fa-solid fa-xmark"></i></button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$data['casier']): ?>
                        <li class="list-group-item px-0 text-muted">Casier vierge.</li>
                    <?php endif; ?>
                </ul>
                <form method="post" action="index.php?page=prisonniers&amp;id=<?= $id ?>" class="row g-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="ajouter_crime">
                    <div class="col-12"><input class="form-control" name="crime" placeholder="Nouveau crime" required></div>
                    <div class="col-7"><input type="date" class="form-control" name="date_jugement" title="Date du jugement (facultatif)"></div>
                    <div class="col-5 d-grid"><button class="btn btn-outline-primary"><i class="fa-solid fa-plus"></i> Ajouter</button></div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
