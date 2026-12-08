<?php
declare(strict_types=1);

$_SESSION = [];
session_destroy();
redirect('index.php?page=login');
