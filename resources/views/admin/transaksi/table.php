<table>
    <thead>
    <tr>
        <th>Nota</th>
        <th>Pelanggan</th>
        <th>Tanggal</th>
        <th>Status</th>
        <th>Total</th>
        <?php if (empty($compact)): ?><th>Aksi</th><?php endif; ?>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><a href="?page=tracking&nota=<?= e($row['no_nota']) ?>"><?= e($row['no_nota']) ?></a></td>
            <td><?= e($row['nama_pelanggan']) ?></td>
            <td><?= e($row['tanggal_masuk']) ?></td>
            <td><span class="status"><?= e($row['status_cucian']) ?></span></td>
            <td><?= rupiah($row['total_harga']) ?></td>
            <?php if (empty($compact)): ?>
                <td class="row-actions">
                    <form method="post" action="?page=transaksi_status">
                        <input type="hidden" name="no_nota" value="<?= e($row['no_nota']) ?>">
                        <select name="status_cucian">
                            <?php foreach (status_options() as $status): ?>
                                <option <?= $status === $row['status_cucian'] ? 'selected' : '' ?>><?= e($status) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="button ghost" type="submit">Update</button>
                    </form>
                    <form method="post" action="?page=transaksi_delete" data-confirm="Hapus transaksi ini?">
                        <input type="hidden" name="id" value="<?= e($row['no_nota']) ?>">
                        <button class="button danger" type="submit">Hapus</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
    <?= $rows ? '' : '<tr><td colspan="9" class="empty">Belum ada transaksi.</td></tr>' ?>
    </tbody>
</table>
