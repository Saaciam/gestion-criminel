<?php
/**
 * Bouton de suppression (formulaire POST protégé CSRF).
 * Variables attendues : $url_supp, $message_supp, $libelle_supp (optionnel)
 */
?>
<form method="post" action="<?= e($url_supp) ?>" class="d-inline" data-confirm="<?= e($message_supp) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="supprimer">
    <button class="btn btn-sm btn-outline-danger" type="submit" title="Supprimer">
        <i class="fa-regular fa-trash-can"></i><?= isset($libelle_supp) ? ' ' . e($libelle_supp) : '' ?>
    </button>
</form>
