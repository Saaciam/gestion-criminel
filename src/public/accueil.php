<?php
declare(strict_types=1);

return [
    'titre'         => 'Accueil',
    'informations'  => q('SELECT * FROM information ORDER BY date_information DESC, id_information DESC LIMIT 6')->fetchAll(),
    'nb_recherches' => (int) q('SELECT COUNT(*) FROM prisonnier WHERE id_statut = 1')->fetchColumn(),
];
