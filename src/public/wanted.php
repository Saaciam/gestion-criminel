<?php
declare(strict_types=1);

$recherches = q(
    "SELECT p.*, s.libelle_sexe,
            GROUP_CONCAT(c.crime ORDER BY c.id SEPARATOR ' · ') AS crimes
       FROM prisonnier p
       JOIN sexe s        ON s.id_sexe = p.id_sexe
       LEFT JOIN casier c ON c.matricule_prisonnier = p.matricule_prisonnier
      WHERE p.id_statut = 1
      GROUP BY p.matricule_prisonnier
      ORDER BY p.matricule_prisonnier DESC"
)->fetchAll();

return ['titre' => 'Wanted', 'recherches' => $recherches];
