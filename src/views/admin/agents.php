<div class="d-flex align-items-center mb-3">
    <h1 class="titre-page mb-0 me-auto">Agents</h1>
    <a class="btn btn-bsn" href="index.php?page=agents&amp;action=nouveau"><i class="fa-solid fa-plus"></i> Nouvel agent</a>
</div>

<div class="carte p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr><th>Mat.</th><th>Photo</th><th>Nom</th><th>Prénom</th><th>Naissance</th><th>Sexe</th><th>Taille</th>
                <th>Nationalité</th><th>Grade</th><th>Département</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($data['agents'] as $a): ?>
                <tr>
                    <td><?= (int) $a['matricule_agent'] ?></td>
                    <td><img class="mini" src="<?= e(img_url($a['photo_agent'], '../', 'assets/img/agent.svg')) ?>" alt=""></td>
                    <td><?= e($a['nom_agent']) ?></td>
                    <td><?= e($a['prenom_agent']) ?></td>
                    <td><?= date_fr($a['date_nais']) ?></td>
                    <td><?= e($a['libelle_sexe']) ?></td>
                    <td><?= (int) $a['taille'] ?> cm</td>
                    <td><?= e($a['nationalite']) ?></td>
                    <td><?= e($a['libelle_grade']) ?></td>
                    <td><?= e($a['libelle_departement']) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="index.php?page=agents&amp;action=fiche&amp;id=<?= (int) $a['matricule_agent'] ?>" title="Afficher / modifier"><i class="fa-regular fa-pen-to-square"></i></a>
                        <?php
                        $url_supp     = 'index.php?page=agents&id=' . (int) $a['matricule_agent'];
                        $message_supp = "Supprimer l'agent " . $a['prenom_agent'] . ' ' . $a['nom_agent'] . ' ?';
                        require __DIR__ . '/_supprimer.php';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$data['agents']): ?>
                <tr><td colspan="11" class="text-muted p-3">Aucun agent enregistré.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
