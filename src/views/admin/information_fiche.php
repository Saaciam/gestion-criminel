<?php
$i   = $data['i'];
$id  = $data['id'];
$val = fn(string $k) => e($i[$k] ?? '');
?>
<nav class="mb-3"><a href="index.php?page=informations"><i class="fa-solid fa-arrow-left"></i> Retour à la liste</a></nav>
<h1 class="titre-page"><?= $id ? "Modifier l'information n° $id" : "Ajout d'information" ?></h1>

<form method="post" enctype="multipart/form-data" action="index.php?page=informations<?= $id ? '&amp;id=' . $id : '' ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="enregistrer">
    <div class="row g-4">
        <!-- Aperçu en direct, comme dans la version d'origine -->
        <div class="col-lg-4">
            <div class="carte apercu-info">
                <div class="small text-muted mb-2">Aperçu sur le site</div>
                <img id="apercu-image" src="<?= e(img_url($i['image_info'] ?? '', '../', 'assets/img/info.svg')) ?>" alt="">
                <div id="apercu-date" class="date mt-2"><?= date_fr($i['date_information'] ?? null) ?></div>
                <h3 id="apercu-titre"><?= $val('titre') ?: "Titre de l'info" ?></h3>
                <label class="btn btn-outline-secondary btn-sm mt-2">
                    <i class="fa-regular fa-image"></i> Choisir une image
                    <input type="file" name="image_info" accept="image/*" class="d-none" data-apercu="#apercu-image">
                </label>
                <?php if ($id && !empty($i['image_info'])): ?>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" name="retirer_image" value="1" id="retirer_image">
                        <label class="form-check-label small" for="retirer_image">Retirer l'image actuelle</label>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="carte">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label" for="titre">Titre *</label>
                        <input class="form-control" id="titre" name="titre" value="<?= $val('titre') ?>" placeholder="Entrez une info" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="date_information">Date de publication *</label>
                        <input type="date" class="form-control" id="date_information" name="date_information" value="<?= $val('date_information') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="contenu">Contenu *</label>
                        <textarea class="form-control" id="contenu" name="contenu" rows="12" placeholder="Écrivez ici" required><?= $val('contenu') ?></textarea>
                    </div>
                </div>
                <div class="text-end mt-3">
                    <button class="btn btn-bsn" type="submit"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
</form>
