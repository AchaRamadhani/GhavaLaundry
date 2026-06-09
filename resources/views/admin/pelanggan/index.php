<section class="panel">
    <h1><?= $edit ? 'Edit Pelanggan' : 'Tambah Pelanggan' ?></h1>
    <form class="form grid two" method="post" action="?page=pelanggan_store">
        <label>ID Pelanggan<input name="id_pelanggan" value="<?= e($edit['id_pelanggan'] ?? '') ?>" readonly placeholder="Otomatis"></label>
        <label>Nama Pelanggan<input name="nama_pelanggan" value="<?= e($edit['nama_pelanggan'] ?? '') ?>" required></label>
        <label>No Telp<input name="no_telp" value="<?= e($edit['no_telp'] ?? '') ?>" required></label>
        <div class="actions">
            <button class="button" type="submit">Simpan</button>
            <a class="button ghost" href="?page=pelanggan">Batal</a>
        </div>
    </form>
</section>

<section class="panel">
    <table>
        <thead><tr><th>ID</th><th>Nama</th><th>Telepon</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= e($row['id_pelanggan']) ?></td>
                <td><?= e($row['nama_pelanggan']) ?></td>
                <td><?= e($row['no_telp']) ?></td>
                <td class="row-actions">
                    <a class="button ghost" href="?page=pelanggan&edit=<?= e($row['id_pelanggan']) ?>">Edit</a>
                    <form method="post" action="?page=pelanggan_delete" data-confirm="Hapus data ini?">
                        <input type="hidden" name="id" value="<?= e($row['id_pelanggan']) ?>">
                        <button class="button danger" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?= $rows ? '' : '<tr><td colspan="4" class="empty">Belum ada data.</td></tr>' ?>
        </tbody>
    </table>
</section>
