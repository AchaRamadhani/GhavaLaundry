<section class="panel">
    <h1>Tambah Transaksi</h1>
    <form class="form" method="post" action="?page=transaksi_store">
        <div class="grid two">
            <label>No Nota<input name="no_nota" placeholder="Otomatis"></label>
            <label>Pelanggan
                <select name="id_pelanggan" required>
                    <option value="">Pilih pelanggan</option>
                    <?php foreach ($pelanggan as $row): ?>
                        <option value="<?= e($row['id_pelanggan']) ?>"><?= e($row['nama_pelanggan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tanggal Masuk<input type="datetime-local" name="tanggal_masuk" value="<?= e(date('Y-m-d\TH:i')) ?>"></label>
            <label>Status
                <select name="status_cucian">
                    <?php foreach (status_options() as $status): ?>
                        <option><?= e($status) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Tanggal Selesai<input type="datetime-local" name="tanggal_selesai"></label>
        </div>
        <div class="detail-list" id="detail-list">
            <div class="detail-row">
                <select name="id_paket[]" required>
                    <option value="">Pilih paket</option>
                    <?php foreach ($paket as $row): ?>
                        <option value="<?= e($row['id_paket']) ?>"><?= e($row['nama_paket']) ?> - <?= rupiah($row['harga_per_kg']) ?>/kg</option>
                    <?php endforeach; ?>
                </select>
                <input type="number" step="0.1" min="0.1" name="berat[]" placeholder="Berat kg" required>
                <button class="button ghost remove-detail" type="button">Hapus</button>
            </div>
        </div>
        <div class="actions">
            <button class="button ghost" type="button" id="add-detail">Tambah Paket</button>
            <button class="button" type="submit">Simpan Transaksi</button>
        </div>
    </form>
</section>
