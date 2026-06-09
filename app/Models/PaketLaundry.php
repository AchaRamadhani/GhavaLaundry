<?php

namespace App\Models;

use App\Core\Model;

class PaketLaundry extends Model
{
    public static function all(): array
    {
        return self::db()->query("SELECT * FROM paket_laundry ORDER BY nama_paket")->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM paket_laundry WHERE id_paket = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function save(array $data): void
    {
        $db = self::db();
        $id = $data['id_paket'] ?: generate_id($db, 'paket_laundry', 'id_paket', 'PKT');
        $db->prepare("REPLACE INTO paket_laundry (id_paket, nama_paket, harga_per_kg) VALUES (?, ?, ?)")
            ->execute([$id, trim($data['nama_paket']), (float) $data['harga_per_kg']]);
    }

    public static function delete(string $id): void
    {
        self::db()->prepare("DELETE FROM paket_laundry WHERE id_paket = ?")->execute([$id]);
    }
}
