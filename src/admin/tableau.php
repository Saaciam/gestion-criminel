<?php
declare(strict_types=1);

$compte = fn(string $sql) => (int) q($sql)->fetchColumn();

return [
    'titre'  => 'Tableau de bord',
    'stats'  => [
        'recherches' => $compte('SELECT COUNT(*) FROM prisonnier WHERE id_statut = 1'),
        'detenus'    => $compte('SELECT COUNT(*) FROM prisonnier WHERE id_statut = 3'),
        'agents'     => $compte('SELECT COUNT(*) FROM agent'),
        'plaintes'   => $compte('SELECT COUNT(*) FROM plainte'),
    ],
    'dernieres_plaintes' => q('SELECT id_plainte, nom_plaignant, prenom_plaignant, titre_plainte, date_depot
                                 FROM plainte ORDER BY id_plainte DESC LIMIT 5')->fetchAll(),
];
