<section class="panel">
    <h1><?= $edit ? 'Edit Paket Laundry' : 'Tambah Paket Laundry' ?></h1>
    <form class="form grid two" method="post" action="?page=paket_store">
        <label>ID Paket<input name="id_paket" value="<?= e($edit['id_paket'] ?? '') ?>" readonly placeholder="Otomatis"></label>
        <label>Nama Paket<input name="nama_paket" value="<?= e($edit['nama_paket'] ?? '') ?>" required></label>
        <label>Harga / Kg<input type="number" name="harga_per_kg" value="<?= e((string) ($edit['harga_per_kg'] ?? '')) ?>" required></label>
        <div class="actions">
            <button class="button" type="submit">Simpan</button>
            <a class="button ghost" href="?page=paket">Batal</a>
        </div>
    </form>
</section>

<section class="panel">
    <table>
        <thead><tr><th>ID</th><th>Paket</th><th>Harga / Kg</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row['id_paket']) ?></td>
                <td><?= e($row['nama_paket']) ?></td>
                <td><?= rupiah($row['harga_per_kg']) ?></td>
                <td class="row-actions">
                    <a class="button ghost" href="?page=paket&edit=<?= e($row['id_paket']) ?>">Edit</a>
                    <form method="post" action="?page=paket_delete" data-confirm="Hapus data ini?">
                        <input type="hidden" name="id" value="<?= e($row['id_paket']) ?>">
                        <button class="button danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?= $rows ? '' : '<tr><td colspan="4" class="empty">Belum ada data.</td></tr>' ?>
        </tbody>
    </table>
</section>
