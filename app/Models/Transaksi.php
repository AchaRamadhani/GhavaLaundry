<?php

namespace App\Models;

use App\Core\Model;
use Throwable;

class Transaksi extends Model
{
    public static function all(): array
    {
        return self::db()->query("SELECT t.*, p.nama_pelanggan FROM transaksi t JOIN pelanggan p ON p.id_pelanggan=t.id_pelanggan ORDER BY t.tanggal_masuk DESC")->fetchAll();
    }

    public static function recent(int $limit = 5): array
    {
        return self::db()->query("SELECT t.*, p.nama_pelanggan FROM transaksi t JOIN pelanggan p ON p.id_pelanggan=t.id_pelanggan ORDER BY t.tanggal_masuk DESC LIMIT {$limit}")->fetchAll();
    }

    public static function findForTracking(string $nota): ?array
    {
        $stmt = self::db()->prepare("SELECT t.*, p.nama_pelanggan, p.no_telp FROM transaksi t JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan WHERE t.no_nota = ?");
        $stmt->execute([$nota]);
        return $stmt->fetch() ?: null;
    }

    public static function details(string $nota): array
    {
        $stmt = self::db()->prepare("SELECT d.*, pk.nama_paket FROM detail_transaksi d JOIN paket_laundry pk ON pk.id_paket = d.id_paket WHERE d.no_nota = ?");
        $stmt->execute([$nota]);
        return $stmt->fetchAll();
    }

    public static function counts(): array
    {
        $db = self::db();
        return [
            'Pelanggan' => $db->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn(),
            'Paket' => $db->query("SELECT COUNT(*) FROM paket_laundry")->fetchColumn(),
            'Transaksi' => $db->query("SELECT COUNT(*) FROM transaksi")->fetchColumn(),
            'Pendapatan' => rupiah($db->query("SELECT COALESCE(SUM(total_harga), 0) FROM transaksi")->fetchColumn()),
        ];
    }

    public static function dashboardMetrics(): array
    {
        $db = self::db();

        return [
            'Total Transaksi' => (int) $db->query("SELECT COUNT(*) FROM transaksi")->fetchColumn(),
            'Cucian Aktif' => (int) $db->query("SELECT COUNT(*) FROM transaksi WHERE status_cucian NOT IN ('Selesai','Diambil')")->fetchColumn(),
            'Selesai Hari Ini' => (int) $db->query("SELECT COUNT(*) FROM transaksi WHERE status_cucian = 'Selesai' AND DATE(tanggal_selesai) = CURDATE()")->fetchColumn(),
            'Total Pelanggan' => (int) $db->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn(),
        ];
    }

    public static function statusSummary(): array
    {
        $stmt = self::db()->query("SELECT status_cucian, COUNT(*) AS total FROM transaksi GROUP BY status_cucian");
        $rows = $stmt->fetchAll();
        $total = array_sum(array_column($rows, 'total')) ?: 1;

        return array_map(static function ($row) use ($total) {
            return [
                'status' => $row['status_cucian'],
                'count' => (int) $row['total'],
                'percent' => round($row['total'] * 100 / $total),
            ];
        }, $rows);
    }

    public static function weeklyActivity(int $days = 7): array
    {
        $stmt = self::db()->prepare("SELECT DATE(tanggal_masuk) AS hari, COUNT(*) AS total FROM transaksi WHERE tanggal_masuk >= DATE_SUB(CURDATE(), INTERVAL ? DAY) GROUP BY hari ORDER BY hari ASC");
        $stmt->execute([$days - 1]);
        $rows = $stmt->fetchAll();

        $data = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $data[$date] = 0;
        }

        foreach ($rows as $row) {
            $data[$row['hari']] = (int) $row['total'];
        }

        return array_map(static function ($date, $count) {
            return [
                'label' => date('d/m', strtotime($date)),
                'count' => $count,
            ];
        }, array_keys($data), $data);
    }

    public static function save(array $data, array $admin): void
    {
        $db = self::db();
        $selected = [];
        $total = 0;

        foreach (($data['id_paket'] ?? []) as $index => $idPaket) {
            $berat = (float) (($data['berat'] ?? [])[$index] ?? 0);
            if (!$idPaket || $berat <= 0) {
                continue;
            }

            $stmt = $db->prepare("SELECT harga_per_kg FROM paket_laundry WHERE id_paket = ?");
            $stmt->execute([$idPaket]);
            $harga = (float) $stmt->fetchColumn();
            $subtotal = (int) round($harga * $berat);
            $selected[] = ['id_paket' => $idPaket, 'berat' => $berat, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        if (!$selected) {
            flash('Minimal pilih satu paket dan isi berat cucian.', 'danger');
            redirect_to('transaksi_form');
        }

        $noNota = $data['no_nota'] ?: 'NT' . date('ymdHis');
        $tanggalMasuk = $data['tanggal_masuk'] ? str_replace('T', ' ', $data['tanggal_masuk']) . ':00' : date('Y-m-d H:i:s');
        $tanggalSelesai = $data['tanggal_selesai'] ? str_replace('T', ' ', $data['tanggal_selesai']) . ':00' : null;

        $db->beginTransaction();
        try {
            $db->prepare("REPLACE INTO transaksi (no_nota, id_pelanggan, id_admin, tanggal_masuk, tanggal_selesai, status_cucian, total_harga) VALUES (?, ?, ?, ?, ?, ?, ?)")
                ->execute([$noNota, $data['id_pelanggan'], $admin['id_admin'], $tanggalMasuk, $tanggalSelesai, $data['status_cucian'], $total]);
            $db->prepare("DELETE FROM detail_transaksi WHERE no_nota = ?")->execute([$noNota]);

            foreach ($selected as $detail) {
                $db->prepare("INSERT INTO detail_transaksi VALUES (?, ?, ?, ?, ?)")
                    ->execute([generate_id($db, 'detail_transaksi', 'id_detail', 'DTL'), $noNota, $detail['id_paket'], $detail['berat'], $detail['subtotal']]);
            }

            $db->commit();
        } catch (Throwable $error) {
            $db->rollBack();
            throw $error;
        }
    }

    public static function updateStatus(string $nota, string $status): void
    {
        $tanggalSelesai = in_array($status, ['Selesai', 'Diambil'], true) ? date('Y-m-d H:i:s') : null;
        self::db()->prepare("UPDATE transaksi SET status_cucian = ?, tanggal_selesai = COALESCE(tanggal_selesai, ?) WHERE no_nota = ?")
            ->execute([$status, $tanggalSelesai, $nota]);
    }

    public static function delete(string $nota): void
    {
        self::db()->prepare("DELETE FROM transaksi WHERE no_nota = ?")->execute([$nota]);
    }
}
