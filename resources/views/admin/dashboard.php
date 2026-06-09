<section class="dashboard-cards">
    <?php 
        $icons = [
            'Total Transaksi' => '📋',
            'Cucian Aktif' => '🛒',
            'Selesai Hari Ini' => '✓',
            'Total Pelanggan' => '👥'
        ];
        $colors = [
            'Total Transaksi' => '#4facfe',
            'Cucian Aktif' => '#00d4ff',
            'Selesai Hari Ini' => '#a855f7',
            'Total Pelanggan' => '#fbbf24'
        ];
    ?>
    <?php foreach ($cards as $label => $value): ?>
        <article class="stat-card" style="--card-color: <?= $colors[$label] ?? '#667eea' ?>">
            <div class="stat-icon"><?= $icons[$label] ?? '📊' ?></div>
            <span><?= e($label) ?></span>
            <strong><?= e((string) $value) ?></strong>
        </article>
    <?php endforeach; ?>
</section>

<section class="dashboard-grid">
    <section class="panel dashboard-status">
        <div class="panel-head">
            <h2>Status Cucian Aktif</h2>
            <span class="text-muted"><?= array_sum(array_column($status, 'count')) ?> Total</span>
        </div>
        <div class="status-display">
            <?php 
                $colors = ['#667eea', '#764ba2', '#f093fb', '#4facfe', '#00f2fe', '#43e97b', '#fa709a', '#fee140'];
                $total = array_sum(array_column($status, 'count')) ?: 1;
                $cx = 100;
                $cy = 100;
                $r = 80;
                $strokeDashOffset = 0;
                $circumference = 2 * M_PI * $r;
            ?>
            <svg class="pie-svg" viewBox="0 0 200 200">
                <!-- Background circle -->
                <circle cx="100" cy="100" r="80" 
                    fill="none" stroke="#e8edf3" stroke-width="16"
                />
                <?php 
                    foreach ($status as $idx => $item): 
                        $percent = ($item['count'] / $total);
                        $dashLength = $circumference * $percent;
                        $color = $colors[$idx % count($colors)];
                ?>
                <circle cx="100" cy="100" r="80" 
                    fill="none" stroke="<?= e($color) ?>" stroke-width="16"
                    stroke-dasharray="<?= $dashLength ?> <?= $circumference ?>"
                    stroke-dashoffset="<?= -$strokeDashOffset ?>"
                    transform="rotate(-90 100 100)"
                />
                <?php
                        $strokeDashOffset += $dashLength;
                    endforeach;
                ?>
            </svg>
            <div class="status-legend">
                <?php foreach ($status as $idx => $item): ?>
                    <div class="legend-row">
                        <div class="legend-dot" style="background-color: <?= e($colors[$idx % count($colors)]) ?>"></div>
                        <strong><?= e($item['status']) ?></strong>
                        <span class="count"><?= e($item['count']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="panel dashboard-transactions">
        <div class="panel-head">
            <h2>Transaksi Terbaru</h2>
        </div>
        <?php $rows = $recent; $compact = true; require __DIR__ . '/transaksi/table.php'; ?>
    </section>
</section>



<section class="panel quick-actions">
    <h3>Aksi Cepat</h3>
    <div class="quick-actions-grid">
        <a class="action-card" href="?page=transaksi_form">
            <div class="action-icon">📝</div>
            <strong>Tambah Transaksi</strong>
        </a>
        <a class="action-card" href="?page=transaksi">
            <div class="action-icon">🔄</div>
            <strong>Update Status</strong>
        </a>
        <a class="action-card" href="?page=tracking">
            <div class="action-icon">🔍</div>
            <strong>Tracking Cucian</strong>
        </a>
        <a class="action-card" href="?page=pelanggan">
            <div class="action-icon">👥</div>
            <strong>Data Pelanggan</strong>
        </a>
    </div>
</section>

<section class="panel dashboard-chart">
    <div class="panel-head">
        <h2>Grafik Transaksi (7 Hari Terakhir)</h2>
        <a href="?page=transaksi" class="link-primary">Lihat Laporan</a>
    </div>
    <div class="chart-wrapper">
        <svg id="transactionChart" class="line-chart" viewBox="0 0 800 300" preserveAspectRatio="xMidYMid meet">
            <!-- Grid and chart will be rendered by JavaScript -->
        </svg>
    </div>
</section>

<script>
(function() {
    const chartData = <?= json_encode($chart) ?>;
    const svg = document.getElementById('transactionChart');
    
    if (!svg || !chartData || chartData.length === 0) return;
    
    // Configuration
    const padding = { top: 30, right: 40, bottom: 60, left: 50 };
    const width = 800;
    const height = 300;
    const plotWidth = width - padding.left - padding.right;
    const plotHeight = height - padding.top - padding.bottom;
    
    // Calculate max value and scale
    const maxValue = Math.max(...chartData.map(d => d.count), 10);
    const yScale = plotHeight / maxValue;
    const xStep = plotWidth / (chartData.length - 1 || 1);
    
    let svgContent = '';
    
    // Background
    svgContent += `<rect x="${padding.left}" y="${padding.top}" width="${plotWidth}" height="${plotHeight}" fill="#fafbfc" stroke="#e8edf3" stroke-width="1" rx="8"/>`;
    
    // Grid lines
    for (let i = 0; i <= 4; i++) {
        const y = padding.top + (plotHeight / 4) * i;
        const value = Math.round(maxValue - (maxValue / 4) * i);
        svgContent += `<line x1="${padding.left}" y1="${y}" x2="${width - padding.right}" y2="${y}" stroke="#f0f0f0" stroke-width="1"/>`;
        svgContent += `<text x="${padding.left - 10}" y="${y + 5}" font-size="12" fill="#999" text-anchor="end">${value}</text>`;
    }
    
    // Y-axis
    svgContent += `<line x1="${padding.left}" y1="${padding.top}" x2="${padding.left}" y2="${height - padding.bottom}" stroke="#e8edf3" stroke-width="2"/>`;
    
    // X-axis
    svgContent += `<line x1="${padding.left}" y1="${height - padding.bottom}" x2="${width - padding.right}" y2="${height - padding.bottom}" stroke="#e8edf3" stroke-width="2"/>`;
    
    // Calculate points for line chart
    const points = chartData.map((d, i) => {
        const x = padding.left + (i * xStep);
        const y = height - padding.bottom - (d.count * yScale);
        return { x, y, ...d };
    });
    
    // Draw line
    if (points.length > 1) {
        const polylinePoints = points.map(p => `${p.x},${p.y}`).join(' ');
        svgContent += `<polyline points="${polylinePoints}" fill="none" stroke="#2563eb" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>`;
    }
    
    // Draw circles and labels
    points.forEach((p, i) => {
        svgContent += `<circle cx="${p.x}" cy="${p.y}" r="5" fill="#2563eb" stroke="#fff" stroke-width="2"/>`;
        svgContent += `<text x="${p.x}" y="${p.y - 15}" font-size="11" fill="#2563eb" text-anchor="middle" font-weight="bold">${p.count}</text>`;
        svgContent += `<text x="${p.x}" y="${height - padding.bottom + 25}" font-size="12" fill="#999" text-anchor="middle">${p.label}</text>`;
    });
    
    svg.innerHTML = svgContent;
})();
</script>

