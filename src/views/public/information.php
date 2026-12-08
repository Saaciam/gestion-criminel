<?php $i = $data['info']; ?>
<section class="container py-5">
    <article class="article-info mx-auto">
        <a href="index.php" class="small"><i class="fa-solid fa-arrow-left"></i> Retour à l'accueil</a>
        <div class="date mt-3"><i class="fa-regular fa-calendar"></i> <?= date_fr($i['date_information']) ?></div>
        <h1><?= e($i['titre']) ?></h1>
        <?php if ($i['image_info']): ?>
            <img src="<?= e($i['image_info']) ?>" alt="" class="img-fluid rounded my-3">
        <?php endif; ?>
        <div class="contenu"><?= nl2br(e($i['contenu'])) ?></div>
    </article>
</section>
