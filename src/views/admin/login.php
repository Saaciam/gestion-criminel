<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion · Espace agents BSN</title>
    <link rel="icon" href="../assets/img/bsn.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="page-login">
<main class="carte-login">
    <img src="../assets/img/bsn-blanc.svg" alt="BSN" class="logo-login">
    <h1>Espace agents</h1>
    <?php if ($data['erreur']): ?>
        <div class="alert alert-danger py-2"><?= e($data['erreur']) ?></div>
    <?php endif; ?>
    <form method="post" action="index.php?page=login">
        <?= csrf_field() ?>
        <div class="form-floating mb-3">
            <input class="form-control" id="identifiant" name="identifiant" placeholder="Identifiant"
                   value="<?= e($data['identifiant']) ?>" required autofocus>
            <label for="identifiant">Identifiant</label>
        </div>
        <div class="form-floating mb-3">
            <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" placeholder="Mot de passe" required>
            <label for="mot_de_passe">Mot de passe</label>
        </div>
        <button class="btn btn-bsn w-100 py-2" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Se connecter</button>
    </form>
    <a href="../" class="d-block mt-3 small text-white-50"><i class="fa-solid fa-arrow-left"></i> Retour au site public</a>
</main>
</body>
</html>
