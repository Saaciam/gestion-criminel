<h1 class="titre-page">Plaintes</h1>

<div class="row g-4">
    <div class="<?= $data['plainte'] ? 'col-xl-7' : 'col-12' ?>">
        <div class="carte p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>N°</th><th>Plaignant</th><th>Contact</th><th>Déposée le</th><th>Objet</th><th>Mis en cause</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($data['plaintes'] as $pl): $actif = $data['plainte'] && $data['plainte']['id_plainte'] === $pl['id_plainte']; ?>
                        <tr class="<?= $actif ? 'table-primary' : '' ?>">
                            <td><?= (int) $pl['id_plainte'] ?></td>
                            <td><?= e($pl['prenom_plaignant'] . ' ' . $pl['nom_plaignant']) ?></td>
                            <td class="text-nowrap"><?= e($pl['contact']) ?></td>
                            <td class="text-nowrap"><?= date_fr($pl['date_depot']) ?></td>
                            <td><?= e($pl['titre_plainte']) ?></td>
                            <td><?= e($pl['destinataire_plainte']) ?></td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="index.php?page=plaintes&amp;id=<?= (int) $pl['id_plainte'] ?>" title="Afficher"><i class="fa-regular fa-eye"></i></a>
                                <?php
                                $url_supp     = 'index.php?page=plaintes&id=' . (int) $pl['id_plainte'];
                                $message_supp = 'Supprimer la plainte n° ' . $pl['id_plainte'] . ' ?';
                                require __DIR__ . '/_supprimer.php';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$data['plaintes']): ?>
                        <tr><td colspan="7" class="text-muted p-3">Aucune plainte reçue.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($pl = $data['plainte']): ?>
        <div class="col-xl-5">
            <div class="carte">
                <div class="d-flex justify-content-between align-items-start">
                    <h2>Plainte n° <?= (int) $pl['id_plainte'] ?></h2>
                    <a href="index.php?page=plaintes" class="btn-close" aria-label="Rabattre"></a>
                </div>
                <h3 class="h5 text-primary"><?= e($pl['titre_plainte']) ?></h3>
                <p class="description-plainte"><?= nl2br(e($pl['description'])) ?></p>
                <dl class="row small mb-0">
                    <dt class="col-5">Plaignant</dt><dd class="col-7"><?= e($pl['prenom_plaignant'] . ' ' . $pl['nom_plaignant']) ?></dd>
                    <dt class="col-5">Né(e) le</dt><dd class="col-7"><?= date_fr($pl['date_nais']) ?> (<?= age($pl['date_nais']) ?> ans)</dd>
                    <dt class="col-5">Sexe</dt><dd class="col-7"><?= e($pl['libelle_sexe']) ?></dd>
                    <dt class="col-5">Nationalité</dt><dd class="col-7"><?= e($pl['nationalite']) ?></dd>
                    <dt class="col-5">Habite à</dt><dd class="col-7"><?= e($pl['lieu_habitation']) ?></dd>
                    <dt class="col-5">Téléphone</dt><dd class="col-7"><a href="tel:<?= e($pl['contact']) ?>"><?= e($pl['contact']) ?></a></dd>
                    <dt class="col-5">E-mail</dt><dd class="col-7"><?= $pl['email'] ? '<a href="mailto:' . e($pl['email']) . '">' . e($pl['email']) . '</a>' : '—' ?></dd>
                    <dt class="col-5">Déposée le</dt><dd class="col-7"><?= date_fr($pl['date_depot']) ?></dd>
                    <dt class="col-5">Mis en cause</dt><dd class="col-7"><?= e($pl['destinataire_plainte']) ?></dd>
                </dl>
            </div>
        </div>
    <?php endif; ?>
</div>
