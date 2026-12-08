<section class="hero">
    <div class="container">
        <h1>Bienvenue<br>sur la page du Bureau de Sécurité Nationale</h1>
        <p class="lead">Informations officielles, avis de recherche et dépôt de plainte en ligne.</p>
        <div class="d-flex flex-wrap gap-3">
            <a href="index.php?page=wanted" class="btn btn-danger btn-lg">
                <i class="fa-solid fa-user-secret"></i> <?= $data['nb_recherches'] ?> personne(s) recherchée(s)
            </a>
            <a href="index.php?page=plainte" class="btn btn-light btn-lg"><i class="fa-solid fa-file-pen"></i> Déposer une plainte</a>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="bandeau"><span></span><h2>Information</h2><span></span></div>

    <?php if (!$data['informations']): ?>
        <p class="text-center text-white-50">Aucune information publiée pour le moment.</p>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($data['informations'] as $i): ?>
            <div class="col-md-6 col-lg-4">
                <a class="carte-info" href="index.php?page=information&amp;id=<?= (int) $i['id_information'] ?>">
                    <div class="carte-img" style="background-image:url('<?= e(img_url($i['image_info'], '', 'assets/img/info.svg')) ?>')"></div>
                    <div class="p-3">
                        <div class="date"><i class="fa-regular fa-calendar"></i> <?= date_fr($i['date_information']) ?></div>
                        <h3><?= e($i['titre']) ?></h3>
                        <p><?= e(mb_strimwidth($i['contenu'], 0, 140, '…')) ?></p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="container pb-5">
    <div class="bandeau"><span></span><h2>À propos</h2><span></span></div>
    <div class="row g-4 apropos">
        <div class="col-md-4">
            <i class="fa-solid fa-bullhorn"></i>
            <h3>Informer</h3>
            <p>Le BSN publie ici ses communiqués, ses campagnes de recrutement et ses appels à témoins.</p>
        </div>
        <div class="col-md-4">
            <i class="fa-solid fa-magnifying-glass"></i>
            <h3>Rechercher</h3>
            <p>La rubrique Wanted présente les personnes activement recherchées. Ne les approchez pas : appelez le 170.</p>
        </div>
        <div class="col-md-4">
            <i class="fa-solid fa-scale-balanced"></i>
            <h3>Protéger</h3>
            <p>Chaque citoyen peut déposer une plainte en ligne. Elle est transmise aux agents du département concerné.</p>
        </div>
    </div>
</section>
