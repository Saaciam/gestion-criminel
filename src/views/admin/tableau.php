<h1 class="titre-page">Tableau de bord</h1>

<div class="row g-4 mb-4">
    <?php
    $tuiles = [
        ['recherches', 'Personnes recherchées', 'fa-user-secret', 'danger', 'prisonniers'],
        ['detenus', 'Détenus', 'fa-handcuffs', 'secondary', 'prisonniers'],
        ['agents', 'Agents', 'fa-user-shield', 'primary', 'agents'],
        ['plaintes', 'Plaintes reçues', 'fa-file-signature', 'warning', 'plaintes'],
    ];
    foreach ($tuiles as [$cle, $libelle, $icone, $couleur, $lien]): ?>
        <div class="col-sm-6 col-xl-3">
            <a href="index.php?page=<?= $lien ?>" class="tuile border-<?= $couleur ?>">
                <i class="fa-solid <?= $icone ?> text-<?= $couleur ?>"></i>
                <div>
                    <div class="valeur"><?= $data['stats'][$cle] ?></div>
                    <div class="libelle"><?= $libelle ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="carte">
            <h2>Dernières plaintes</h2>
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>N°</th><th>Plaignant</th><th>Objet</th><th>Déposée le</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($data['dernieres_plaintes'] as $pl): ?>
                    <tr>
                        <td><?= (int) $pl['id_plainte'] ?></td>
                        <td><?= e($pl['prenom_plaignant'] . ' ' . $pl['nom_plaignant']) ?></td>
                        <td><?= e($pl['titre_plainte']) ?></td>
                        <td><?= date_fr($pl['date_depot']) ?></td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="index.php?page=plaintes&amp;id=<?= (int) $pl['id_plainte'] ?>">Ouvrir</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$data['dernieres_plaintes']): ?>
                    <tr><td colspan="5" class="text-muted">Aucune plainte.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="carte">
            <h2>Actions rapides</h2>
            <div class="d-grid gap-2">
                <a class="btn btn-bsn" href="index.php?page=prisonniers&amp;action=nouveau"><i class="fa-solid fa-plus"></i> Enregistrer un prisonnier / avis de recherche</a>
                <a class="btn btn-outline-primary" href="index.php?page=agents&amp;action=nouveau"><i class="fa-solid fa-plus"></i> Ajouter un agent</a>
                <a class="btn btn-outline-primary" href="index.php?page=informations&amp;action=nouveau"><i class="fa-solid fa-plus"></i> Publier une information</a>
            </div>
        </div>
    </div>
</div>
