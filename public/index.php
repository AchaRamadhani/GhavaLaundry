<?php

declare(strict_types=1);

$router = require __DIR__ . '/../bootstrap/app.php';
require __DIR__ . '/../routes/web.php';

$router->dispatch();
