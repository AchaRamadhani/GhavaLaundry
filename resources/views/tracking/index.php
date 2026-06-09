<section class="hero">
    <h1>Tracking Cucian Ghava Laundry</h1>
    <p>Masukkan nomor nota untuk melihat status cucian pelanggan.</p>
    <form class="search" method="get">
        <input type="hidden" name="page" value="tracking">
        <input name="nota" placeholder="Contoh: NT260609120000" value="<?= e($nota) ?>">
        <button class="button" type="submit">Cari Nota</button>
    </form>
</section>

<?php if ($nota && !$transaksi): ?>
    <div class="empty">Nomor nota tidak ditemukan.</div>
<?php elseif ($transaksi): ?>
    <section class="panel">
        <div class="panel-head">
            <div>
                <h2><?= e($transaksi['no_nota']) ?></h2>
                <p><?= e($transaksi['nama_pelanggan']) ?> - <?= e($transaksi['no_telp']) ?></p>
            </div>
            <span class="status"><?= e($transaksi['status_cucian']) ?></span>
        </div>
        <div class="timeline">
            <?php foreach (status_options() as $status): ?>
                <span class="<?= array_search($status, status_options(), true) <= array_search($transaksi['status_cucian'], status_options(), true) ? 'active' : '' ?>"><?= e($status) ?></span>
            <?php endforeach; ?>
        </div>
        <table>
            <thead><tr><th>Paket</th><th>Berat</th><th>Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($details as $detail): ?>
                <tr><td><?= e($detail['nama_paket']) ?></td><td><?= e((string) $detail['berat']) ?> kg</td><td><?= rupiah($detail['subtotal']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr><th colspan="2">Total</th><th><?= rupiah($transaksi['total_harga']) ?></th></tr></tfoot>
        </table>
    </section>
<?php endif; ?>
