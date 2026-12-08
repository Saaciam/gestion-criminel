<div class="d-flex flex-wrap align-items-center gap-3 mb-3">
    <h1 class="titre-page mb-0 me-auto">Prison</h1>
    <form id="form-recherche" class="d-flex gap-2" role="search" onsubmit="return false">
        <select id="filtre-statut" class="form-select" aria-label="Filtrer par statut">
            <option value="0">Tous les statuts</option>
            <?= options(ref('statut'), '') ?>
        </select>
        <div class="input-group">
            <input type="search" id="recherche" class="form-control" placeholder="Nom, prénom, matricule, crime…" aria-label="Rechercher">
            <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
        </div>
    </form>
    <a class="btn btn-bsn" href="index.php?page=prisonniers&amp;action=nouveau"><i class="fa-solid fa-plus"></i> Nouveau</a>
</div>

<div class="carte p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="table-prisonniers">
            <thead>
            <tr>
                <th>Mat.</th><th>Photo</th><th>Nom</th><th>Prénom</th><th>Naissance</th><th>Nationalité</th>
                <th>Taille</th><th>Profession</th><th>Crime(s)</th><th>Entrée</th><th>Statut</th><th class="text-end">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($data['prisonniers'] as $p): ?>
                <tr>
                    <td><?= (int) $p['matricule_prisonnier'] ?></td>
                    <td><img class="mini" src="<?= e(img_url($p['photo_prisonnier'], '../')) ?>" alt=""></td>
                    <td><?= e($p['nom_prisonnier']) ?></td>
                    <td><?= e($p['prenom_prisonnier']) ?></td>
                    <td><?= date_fr($p['date_nais']) ?></td>
                    <td><?= e($p['nationalite']) ?></td>
                    <td><?= (int) $p['taille'] ?> cm</td>
                    <td><?= e($p['profession']) ?></td>
                    <td><?= e($p['crimes'] ?? '—') ?></td>
                    <td><?= date_fr($p['date_entree']) ?></td>
                    <td><span class="badge <?= statut_badge((int) $p['id_statut']) ?>"><?= e($p['libelle_statut']) ?></span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="index.php?page=prisonniers&amp;action=fiche&amp;id=<?= (int) $p['matricule_prisonnier'] ?>" title="Afficher / modifier"><i class="fa-regular fa-pen-to-square"></i></a>
                        <?php
                        $url_supp     = 'index.php?page=prisonniers&id=' . (int) $p['matricule_prisonnier'];
                        $message_supp = 'Supprimer ' . $p['prenom_prisonnier'] . ' ' . $p['nom_prisonnier'] . ' et tout son casier ?';
                        require __DIR__ . '/_supprimer.php';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p id="aucun-resultat" class="p-3 text-muted <?= $data['prisonniers'] ? 'd-none' : '' ?>">Aucun prisonnier trouvé.</p>
</div>

<!-- Modèle de ligne utilisé par la recherche AJAX (assets/js/admin.js) -->
<template id="modele-suppression"><?php
    $url_supp = 'index.php?page=prisonniers&id=__ID__';
    $message_supp = 'Supprimer __NOM__ et tout son casier ?';
    require __DIR__ . '/_supprimer.php';
?></template>
