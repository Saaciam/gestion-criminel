<?php
// Si le projet est copié tel quel dans htdocs (XAMPP / WAMP / Laragon),
// on redirige vers le dossier public/, seul dossier accessible depuis le web.
header('Location: public/');
exit;
