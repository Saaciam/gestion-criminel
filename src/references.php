<?php
declare(strict_types=1);

/**
 * Tables de référence (sexe, statut, grade, département) sous forme id => libellé.
 */
function ref(string $table): array
{
    static $cache = [];
    $map = [
        'sexe'        => ['id_sexe', 'libelle_sexe'],
        'statut'      => ['id_statut', 'libelle_statut'],
        'grade'       => ['id_grade', 'libelle_grade'],
        'departement' => ['id_departement', 'libelle_departement'],
    ];
    if (!isset($map[$table])) {
        throw new InvalidArgumentException("Table de référence inconnue : $table");
    }
    if (!isset($cache[$table])) {
        [$id, $lib] = $map[$table];
        $cache[$table] = q("SELECT $id, $lib FROM $table ORDER BY $id")
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    return $cache[$table];
}

/** Classe Bootstrap du badge de statut. */
function statut_badge(int $id): string
{
    return match ($id) {
        1       => 'text-bg-danger',
        2       => 'text-bg-success',
        3       => 'text-bg-secondary',
        default => 'text-bg-light',
    };
}
