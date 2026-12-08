<?php
declare(strict_types=1);

/**
 * Recherche des prisonniers par nom, prénom, matricule ou crime, filtrable par statut.
 */
function rechercher_prisonniers(string $texte = '', int $statut = 0): array
{
    $sql = "SELECT p.matricule_prisonnier, p.nom_prisonnier, p.prenom_prisonnier, p.date_nais,
                   p.nationalite, p.taille, p.profession, p.date_entree, p.photo_prisonnier,
                   p.id_statut, st.libelle_statut, s.libelle_sexe,
                   GROUP_CONCAT(c.crime ORDER BY c.id SEPARATOR ', ') AS crimes
              FROM prisonnier p
              JOIN statut st     ON st.id_statut = p.id_statut
              JOIN sexe s        ON s.id_sexe = p.id_sexe
              LEFT JOIN casier c ON c.matricule_prisonnier = p.matricule_prisonnier
             WHERE 1 = 1";
    $params = [];

    $texte = trim($texte);
    if ($texte !== '') {
        // Requêtes préparées natives : un nom de paramètre ne peut servir qu'une fois.
        $sql .= " AND (p.nom_prisonnier LIKE :t1 OR p.prenom_prisonnier LIKE :t2
                  OR CAST(p.matricule_prisonnier AS CHAR) = :exact
                  OR EXISTS (SELECT 1 FROM casier c2
                              WHERE c2.matricule_prisonnier = p.matricule_prisonnier AND c2.crime LIKE :t3))";
        $params['t1'] = $params['t2'] = $params['t3'] = '%' . $texte . '%';
        $params['exact'] = $texte;
    }
    if ($statut > 0) {
        $sql .= ' AND p.id_statut = :statut';
        $params['statut'] = $statut;
    }
    $sql .= ' GROUP BY p.matricule_prisonnier ORDER BY p.matricule_prisonnier DESC';

    return q($sql, $params)->fetchAll();
}
