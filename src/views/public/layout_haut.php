<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?> · BSN</title>
    <link rel="icon" href="assets/img/bsn.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/site.css" rel="stylesheet">
</head>
<body>
<header class="bsn-header shadow-sm">
    <nav class="navbar navbar-expand-md bg-white">
        <div class="container">
            <a class="navbar-brand" href="index.php"><img src="assets/img/bsn.svg" alt="BSN" class="logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse justify-content-end" id="menu">
                <ul class="navbar-nav gap-md-3">
                    <?php foreach (['accueil' => 'Accueil', 'wanted' => 'Wanted', 'plainte' => 'Plaintes'] as $p => $l): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $page === $p ? 'active' : '' ?>" href="index.php?page=<?= $p ?>"><?= $l ?></a>
                        </li>
                    <?php endforeach; ?>
                    <li class="nav-item"><a class="nav-link nav-admin" href="admin/"><i class="fa-solid fa-lock"></i> Espace agents</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<main>
<?php if ($f = flash()): ?>
    <div class="container mt-4">
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show">
            <?= e($f['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    </div>
<?php endif; ?>
