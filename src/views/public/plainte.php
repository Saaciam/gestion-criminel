<?php
$v   = $data['valeurs'];
$err = $data['erreurs'];
// Petit utilitaire local : classe et message d'erreur d'un champ.
$inv = fn(string $c) => isset($err[$c]) ? ' is-invalid' : '';
$msg = fn(string $c) => isset($err[$c]) ? '<div class="invalid-feedback">' . e($err[$c]) . '</div>' : '';
?>
<section class="container py-5">
    <div class="formulaire-plainte mx-auto">
        <h2 class="form-title">Service des plaintes</h2>
        <p class="text-muted">Les champs marqués d'un * sont obligatoires. Vos données ne sont visibles que par les agents habilités.</p>

        <?php if ($err): ?>
            <div class="alert alert-danger">Le formulaire contient des erreurs, vérifiez les champs en rouge.</div>
        <?php endif; ?>

        <form method="post" action="index.php?page=plainte" novalidate>
            <?= csrf_field() ?>
            <fieldset>
                <legend>Vos informations</legend>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nom_plaignant">Nom *</label>
                        <input class="form-control<?= $inv('nom_plaignant') ?>" name="nom_plaignant" id="nom_plaignant" value="<?= e($v['nom_plaignant']) ?>" required>
                        <?= $msg('nom_plaignant') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="prenom_plaignant">Prénom *</label>
                        <input class="form-control<?= $inv('prenom_plaignant') ?>" name="prenom_plaignant" id="prenom_plaignant" value="<?= e($v['prenom_plaignant']) ?>" required>
                        <?= $msg('prenom_plaignant') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="date_nais">Date de naissance *</label>
                        <input type="date" class="form-control<?= $inv('date_nais') ?>" name="date_nais" id="date_nais" value="<?= e($v['date_nais']) ?>" max="<?= date('Y-m-d') ?>" required>
                        <?= $msg('date_nais') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="id_sexe">Sexe *</label>
                        <select class="form-select<?= $inv('id_sexe') ?>" name="id_sexe" id="id_sexe" required>
                            <option value="">— Choisir —</option>
                            <?= options(ref('sexe'), $v['id_sexe']) ?>
                        </select>
                        <?= $msg('id_sexe') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="nationalite">Nationalité *</label>
                        <input class="form-control<?= $inv('nationalite') ?>" name="nationalite" id="nationalite" value="<?= e($v['nationalite']) ?>" required>
                        <?= $msg('nationalite') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="lieu_habitation">Lieu d'habitation *</label>
                        <input class="form-control<?= $inv('lieu_habitation') ?>" name="lieu_habitation" id="lieu_habitation" value="<?= e($v['lieu_habitation']) ?>" required>
                        <?= $msg('lieu_habitation') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="contact">Téléphone *</label>
                        <input type="tel" class="form-control<?= $inv('contact') ?>" name="contact" id="contact" value="<?= e($v['contact']) ?>" required>
                        <?= $msg('contact') ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="email">E-mail</label>
                        <input type="email" class="form-control<?= $inv('email') ?>" name="email" id="email" value="<?= e($v['email']) ?>">
                        <?= $msg('email') ?>
                    </div>
                </div>
            </fieldset>

            <fieldset class="mt-4">
                <legend>La plainte</legend>
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label" for="titre_plainte">Objet de la plainte *</label>
                        <input class="form-control<?= $inv('titre_plainte') ?>" name="titre_plainte" id="titre_plainte" value="<?= e($v['titre_plainte']) ?>" placeholder="Ex. : vol, agression, escroquerie…" required>
                        <?= $msg('titre_plainte') ?>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="destinataire_plainte">Personne mise en cause</label>
                        <input class="form-control" name="destinataire_plainte" id="destinataire_plainte" value="<?= e($v['destinataire_plainte']) ?>" placeholder="Laisser vide si inconnue">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="description">Description des faits *</label>
                        <textarea class="form-control<?= $inv('description') ?>" name="description" id="description" rows="6" required><?= e($v['description']) ?></textarea>
                        <?= $msg('description') ?>
                    </div>
                </div>
            </fieldset>

            <div class="text-end mt-4">
                <button class="btn btn-bsn btn-lg" type="submit"><i class="fa-solid fa-paper-plane"></i> Envoyer la plainte</button>
            </div>
        </form>
    </div>
</section>
