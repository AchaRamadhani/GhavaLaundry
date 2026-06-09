<?php

namespace App\Core;

use Database;
use PDO;

class Model
{
    protected static function db(): PDO
    {
        return Database::connection();
    }
}
