<section class="container py-5">
    <div class="bandeau"><span></span><h2>Wanted</h2><span></span></div>
    <p class="text-center text-white mb-5">
        Si vous reconnaissez l'une de ces personnes, ne tentez rien : composez le <strong>170</strong>
        ou <a class="link-light" href="index.php?page=plainte">signalez-le en ligne</a>.
    </p>

    <?php if (!$data['recherches']): ?>
        <p class="text-center text-white-50">Aucune personne recherchée actuellement.</p>
    <?php endif; ?>

    <div class="row g-4 justify-content-center">
        <?php foreach ($data['recherches'] as $p): ?>
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <article class="affiche">
                    <div class="affiche-titre">WANTED</div>
                    <img src="<?= e(img_url($p['photo_prisonnier'])) ?>" alt="Photo de <?= e($p['prenom_prisonnier'] . ' ' . $p['nom_prisonnier']) ?>">
                    <div class="affiche-nom"><?= e(mb_strtoupper($p['nom_prisonnier'])) ?> <?= e($p['prenom_prisonnier']) ?></div>
                    <dl>
                        <dt>Crime(s)</dt><dd><?= e($p['crimes'] ?: 'Non précisé') ?></dd>
                        <dt>Âge</dt><dd><?= age($p['date_nais']) ?> ans</dd>
                        <dt>Taille</dt><dd><?= (int) $p['taille'] ?> cm</dd>
                        <dt>Nationalité</dt><dd><?= e($p['nationalite']) ?></dd>
                    </dl>
                    <div class="affiche-ref">Réf. BSN-<?= str_pad((string) $p['matricule_prisonnier'], 5, '0', STR_PAD_LEFT) ?></div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</section>
