<?php
declare(strict_types=1);

/** Échappe une valeur pour l'affichage HTML. */
function e(mixed $v): string
{
    return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Redirige puis arrête le script. */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Message flash affiché une seule fois. */
function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- Protection CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Session expirée, rechargez la page et recommencez.');
    }
}

/* ---------- Authentification admin ---------- */

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_admin(): void
{
    if (!current_user()) {
        redirect('index.php?page=login');
    }
}

/* ---------- Formulaires ---------- */

/** Récupère un champ texte POST nettoyé. */
function post(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    if (!is_string($v)) {
        return $default;
    }
    // Texte reçu dans un autre encodage (ancien navigateur, outil en ligne de commande) : on le convertit.
    if (!mb_check_encoding($v, 'UTF-8')) {
        $v = mb_convert_encoding($v, 'UTF-8', 'Windows-1252');
    }
    return trim($v);
}

/** Date valide au format AAAA-MM-JJ, ou null. */
function valid_date(string $d): ?string
{
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return ($dt && $dt->format('Y-m-d') === $d) ? $d : null;
}

/** Formate une date SQL en JJ/MM/AAAA. */
function date_fr(?string $d): string
{
    if (!$d) {
        return '—';
    }
    $dt = DateTime::createFromFormat('Y-m-d', substr($d, 0, 10));
    return $dt ? $dt->format('d/m/Y') : '—';
}

/** Âge à partir d'une date de naissance. */
function age(?string $d): string
{
    if (!$d) {
        return '';
    }
    return (string) (new DateTime($d))->diff(new DateTime())->y;
}

/**
 * Enregistre une image envoyée dans public/uploads.
 * Retourne le chemin relatif (uploads/xxx.jpg), null si aucun fichier,
 * ou lève une exception si le fichier est refusé.
 */
function upload_image(string $field): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Échec de l'envoi de l'image (code {$f['error']}).");
    }
    if ($f['size'] > $GLOBALS['config']['app']['upload_max']) {
        throw new RuntimeException('Image trop lourde (3 Mo maximum).');
    }

    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($types[$mime])) {
        throw new RuntimeException('Format refusé : JPG, PNG, GIF ou WEBP uniquement.');
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    $nom = bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $nom)) {
        throw new RuntimeException("Impossible d'enregistrer l'image sur le serveur.");
    }
    return 'uploads/' . $nom;
}

/** Supprime une image précédemment envoyée. */
function delete_upload(?string $path): void
{
    if ($path && str_starts_with($path, 'uploads/')) {
        $full = PUBLIC_DIR . '/' . basename(dirname($path)) . '/' . basename($path);
        if (is_file($full)) {
            unlink($full);
        }
    }
}

/**
 * URL d'une image à afficher. $base = préfixe relatif vers public/
 * ('' depuis public/, '../' depuis public/admin/).
 */
function img_url(?string $path, string $base = '', string $defaut = 'assets/img/silhouette.svg'): string
{
    return $base . ($path ?: $defaut);
}

/** Construit les <option> d'une liste. */
function options(array $items, mixed $selected): string
{
    $html = '';
    foreach ($items as $id => $label) {
        $sel   = ((string) $id === (string) $selected) ? ' selected' : '';
        $html .= '<option value="' . e($id) . '"' . $sel . '>' . e($label) . '</option>';
    }
    return $html;
}
