<?php

namespace App\Models;

use App\Core\Model;

class Admin extends Model
{
    public static function findByUsername(string $username): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }
}
