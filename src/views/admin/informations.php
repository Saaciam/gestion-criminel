<div class="d-flex align-items-center mb-3">
    <h1 class="titre-page mb-0 me-auto">Informations</h1>
    <a class="btn btn-bsn" href="index.php?page=informations&amp;action=nouveau"><i class="fa-solid fa-plus"></i> Ajout d'information</a>
</div>

<div class="carte p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>N°</th><th>Image</th><th>Titre</th><th>Publication</th><th>Extrait</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($data['informations'] as $i): ?>
                <tr>
                    <td><?= (int) $i['id_information'] ?></td>
                    <td><img class="mini mini-large" src="<?= e(img_url($i['image_info'], '../', 'assets/img/info.svg')) ?>" alt=""></td>
                    <td class="fw-semibold"><?= e($i['titre']) ?></td>
                    <td class="text-nowrap"><?= date_fr($i['date_information']) ?></td>
                    <td class="text-muted small"><?= e(mb_strimwidth($i['contenu'], 0, 110, '…')) ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="../index.php?page=information&amp;id=<?= (int) $i['id_information'] ?>" target="_blank" title="Voir sur le site"><i class="fa-regular fa-eye"></i></a>
                        <a class="btn btn-sm btn-outline-primary" href="index.php?page=informations&amp;action=fiche&amp;id=<?= (int) $i['id_information'] ?>" title="Modifier"><i class="fa-regular fa-pen-to-square"></i></a>
                        <?php
                        $url_supp     = 'index.php?page=informations&id=' . (int) $i['id_information'];
                        $message_supp = 'Supprimer cette information du site ?';
                        require __DIR__ . '/_supprimer.php';
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$data['informations']): ?>
                <tr><td colspan="6" class="text-muted p-3">Aucune information publiée.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
