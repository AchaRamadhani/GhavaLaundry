<?php

namespace App\Http\Controllers;

use Database;
use Throwable;

class InstallController extends Controller
{
    public function index(): void
    {
        $config = require __DIR__ . '/../../../config/database.php';
        $pdo = Database::connection(false);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `{$config['database']}`");

        $sql = file_get_contents(__DIR__ . '/../../../database/ghava_laundry_acha.sql');
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
            if (str_starts_with($statement, 'CREATE DATABASE') || str_starts_with($statement, 'USE `')) {
                continue;
            }
            try {
                $pdo->exec($statement);
            } catch (Throwable) {
                // Constraints may already exist when installer is opened repeatedly.
            }
        }

        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE admin SET password = ? WHERE username = 'admin'")->execute([$adminPassword]);

        $this->view('install/index', [], 'admin');
    }
}
