<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titre) ?> · Administration BSN</title>
    <link rel="icon" href="../assets/img/bsn.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
<header class="admin-header">
    <nav class="navbar navbar-expand-xl navbar-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="index.php"><img src="../assets/img/bsn-blanc.svg" alt="BSN" class="logo"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <?php
                    $menu = [
                        'tableau'      => ['fa-gauge', 'Tableau de bord'],
                        'prisonniers'  => ['fa-handcuffs', 'Prison'],
                        'agents'       => ['fa-user-shield', 'Agents'],
                        'informations' => ['fa-newspaper', 'Informations'],
                        'plaintes'     => ['fa-file-signature', 'Plaintes'],
                    ];
                    foreach ($menu as $p => [$icone, $libelle]): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $page === $p ? 'active' : '' ?>" href="index.php?page=<?= $p ?>">
                                <i class="fa-solid <?= $icone ?>"></i> <?= $libelle ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <span class="navbar-text me-3"><i class="fa-solid fa-circle-user"></i> <?= e(current_user()['nom']) ?></span>
                <a class="btn btn-sm btn-outline-light me-2" href="../" target="_blank"><i class="fa-solid fa-globe"></i> Site public</a>
                <a class="btn btn-sm btn-light" href="index.php?page=logout"><i class="fa-solid fa-power-off"></i> Déconnexion</a>
            </div>
        </div>
    </nav>
</header>
<main class="container-fluid px-4 py-4">
<?php if ($f = flash()): ?>
    <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show">
        <?= e($f['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
<?php endif; ?>
