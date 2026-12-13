<?php
$event = $report['event'];
$typeLabels = ['money' => 'Uang', 'item' => 'Barang', 'other' => 'Lainnya'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan <?= esc($event->name) ?></title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; text-align: left; font-size: 10px; text-transform: uppercase; }
        th, td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        .stats td { border: 1px solid #e2e8f0; text-align: center; padding: 10px 6px; }
        .stats .num { font-size: 15px; font-weight: bold; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan <?= esc($event->name) ?></h1>
    <p class="muted">
        <?= esc($event->event_type) ?> &middot; <?= esc($event->event_date->toLocalizedString('d MMMM yyyy')) ?>
        <?php if (! empty($event->location)): ?> &middot; <?= esc($event->location) ?><?php endif; ?>
    </p>

    <table class="stats" style="margin-top: 12px;">
        <tr>
            <td><div class="num"><?= esc(number_format($report['total_guest_records'], 0, ',', '.')) ?></div>Catatan tamu</td>
            <td><div class="num"><?= esc(number_format($report['total_visitors'], 0, ',', '.')) ?></div>Total pengunjung</td>
            <td><div class="num">Rp<?= esc(number_format($report['total_money'], 0, ',', '.')) ?></div>Uang diterima</td>
            <td><div class="num"><?= esc(number_format($report['total_non_money'], 0, ',', '.')) ?></div>Barang/lainnya</td>
        </tr>
    </table>

    <h2>Rekapitulasi pemberian</h2>
    <table>
        <thead><tr><th>Jenis</th><th class="right">Jumlah catatan</th><th class="right">Total uang</th></tr></thead>
        <tbody>
            <?php foreach ($report['summary_by_type'] as $row): ?>
                <tr>
                    <td><?= esc($typeLabels[$row['gift_type']] ?? $row['gift_type']) ?></td>
                    <td class="right"><?= esc((string) $row['total_records']) ?></td>
                    <td class="right"><?= $row['gift_type'] === 'money' ? 'Rp' . esc(number_format((float) $row['total_amount'], 0, ',', '.')) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($report['summary_by_type'] === []): ?>
                <tr><td colspan="3" class="muted">Belum ada pemberian tercatat.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Daftar barang yang diterima</h2>
    <table>
        <thead><tr><th>Barang</th><th>Dari</th></tr></thead>
        <tbody>
            <?php foreach ($report['items'] as $item): ?>
                <tr><td><?= esc($item->label()) ?></td><td><?= esc($item->guest_name) ?></td></tr>
            <?php endforeach; ?>
            <?php if ($report['items'] === []): ?>
                <tr><td colspan="2" class="muted">Belum ada barang tercatat.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>Daftar seluruh tamu</h2>
    <table>
        <thead><tr><th>Nama</th><th>Desa</th><th>Datang</th><th>Catatan</th></tr></thead>
        <tbody>
            <?php foreach ($report['guests'] as $guest): ?>
                <tr>
                    <td><?= esc($guest->name) ?></td>
                    <td><?= esc($guest->village ?: '-') ?></td>
                    <td><?= esc($guest->attended_at->toLocalizedString('d MMM HH:mm')) ?></td>
                    <td><?= esc((string) ($guest->notes ?? '')) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($report['guests'] === []): ?>
                <tr><td colspan="4" class="muted">Belum ada tamu tercatat.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="muted" style="margin-top: 16px;">Dicetak <?= esc(date('d/m/Y H:i')) ?> melalui Hadirin</p>
</body>
</html>
