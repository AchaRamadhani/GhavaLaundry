<?php

namespace App\Models;

use App\Core\Model;

class Pelanggan extends Model
{
    public static function all(): array
    {
        return self::db()->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan")->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM pelanggan WHERE id_pelanggan = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function save(array $data): void
    {
        $db = self::db();
        $id = $data['id_pelanggan'] ?: generate_id($db, 'pelanggan', 'id_pelanggan', 'PLG');
        $db->prepare("REPLACE INTO pelanggan (id_pelanggan, nama_pelanggan, no_telp) VALUES (?, ?, ?)")
            ->execute([$id, trim($data['nama_pelanggan']), trim($data['no_telp'])]);
    }

    public static function delete(string $id): void
    {
        self::db()->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?")->execute([$id]);
    }
}
