<?php
$reportHeading = $report_heading ?? 'Laporan Bulanan';
$reportPeriod = $report_period ?? format_date(($year ?? date('Y')) . '-' . ($month ?? date('m')) . '-01', 'month_year');
$reportTitle = $report_title ?? ($reportHeading . ' - ' . $reportPeriod);
$emptyMessage = $empty_message ?? 'Tidak ada berita untuk bulan ini.';
$dateFormat = $date_format ?? 'date_only';
$printedAt = $printed_at ?? format_date(date('Y-m-d H:i:s'), 'full');
$logoDataUri = $logo_data_uri ?? null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($reportTitle) ?></title>
    <style>
        @page {
            margin: 15mm 14mm 18mm 14mm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            font-size: 9px;
            line-height: 1.45;
            color: #1e293b;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .doc-footer {
            position: fixed;
            bottom: -10mm;
            left: 0;
            right: 0;
            border-top: 1px solid #cbd5e1;
            padding-top: 5px;
            font-size: 8px;
            color: #64748b;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #1e3a8a;
            margin-bottom: 14px;
        }

        .header-table td {
            border: none;
            padding: 0 0 10px 0;
            vertical-align: middle;
        }

        .brand-table {
            width: 100%;
            border-collapse: collapse;
        }

        .brand-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo-cell {
            width: 46px;
            padding-right: 10px;
        }

        .logo-img {
            height: 36px;
            width: auto;
        }

        .org-label {
            margin: 0 0 2px 0;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #1e3a8a;
        }

        .doc-title {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
        }

        .doc-period {
            margin: 2px 0 0 0;
            font-size: 10px;
            color: #475569;
        }

        .summary-cell {
            width: 240px;
            text-align: right;
        }

        .summary-box {
            width: 100%;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }

        .summary-box td {
            border: 1px solid #e2e8f0;
            padding: 5px 8px;
            text-align: center;
        }

        .summary-label {
            display: block;
            font-size: 7.5px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .summary-value {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }

        .data-table {
            table-layout: fixed;
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 7px;
            text-align: left;
            vertical-align: top;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table thead th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-color: #1e3a8a;
        }

        .data-table tbody tr {
            page-break-inside: avoid;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .data-table tbody td {
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
        }

        .data-table td.text-center {
            text-align: center;
        }

        .data-table td.text-right,
        .data-table th.text-right {
            text-align: right;
        }

        .data-table th.text-center {
            text-align: center;
        }

        .data-table td a {
            word-break: break-all;
            color: #1d4ed8;
            text-decoration: none;
            font-size: 8px;
        }

        .post-title {
            font-weight: bold;
            color: #0f172a;
        }

        .post-summary {
            color: #334155;
        }

        /* Lebar 6 kolom tepat 100% */
        .data-table th:nth-child(1) {
            width: 4%;
        }

        .data-table th:nth-child(2) {
            width: 20%;
        }

        .data-table th:nth-child(3) {
            width: 38%;
        }

        .data-table th:nth-child(4) {
            width: 19%;
        }

        .data-table th:nth-child(5) {
            width: 8%;
        }

        .data-table th:nth-child(6) {
            width: 11%;
        }
    </style>
</head>

<body>
    <div class="doc-footer">
        Humas Pemerintah Kabupaten Sinjai &bull; Dicetak pada <?= esc($printedAt) ?>
    </div>

    <table class="header-table">
        <tr>
            <td>
                <table class="brand-table">
                    <tr>
                        <?php if (!empty($logoDataUri)): ?>
                            <td class="logo-cell">
                                <img src="<?= $logoDataUri ?>" alt="Logo Sinjai" class="logo-img">
                            </td>
                        <?php endif; ?>
                        <td>
                            <p class="org-label">Humas Pemerintah Kabupaten Sinjai</p>
                            <h1 class="doc-title"><?= esc($reportHeading) ?></h1>
                            <p class="doc-period">Periode: <?= esc($reportPeriod) ?></p>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="summary-cell">
                <table class="summary-box">
                    <tr>
                        <td>
                            <span class="summary-label">Total Berita</span>
                            <span class="summary-value"><?= number_format($total_posts, 0, ',', '.') ?></span>
                        </td>
                        <td>
                            <span class="summary-label">Total Tampilan</span>
                            <span class="summary-value"><?= number_format($total_views, 0, ',', '.') ?></span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Judul Berita</th>
                <th>Ringkasan Berita</th>
                <th>Tautan Berita</th>
                <th class="text-right">Dilihat</th>
                <th>Tanggal Publikasi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($posts)):
                $i = 1;
                foreach ($posts as $post):
                    $cleanContent = html_entity_decode(strip_tags($post['content'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $normalizedContent = trim((string) preg_replace('/\s+/u', ' ', $cleanContent));
                    $postUrl = base_url('post/' . esc($post['slug'] ?? ''));
            ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>
                        <td><span class="post-title"><?= esc($post['title']) ?></span></td>
                        <td><span class="post-summary"><?= esc(word_limiter($normalizedContent, 55, '...')) ?></span></td>
                        <td><a href="<?= $postUrl ?>" target="_blank" rel="noopener noreferrer"><?= $postUrl ?></a></td>
                        <td class="text-right"><?= number_format((int) ($post['views'] ?? 0), 0, ',', '.') ?></td>
                        <td><?= format_date($post['published_at'], $dateFormat) ?></td>
                    </tr>
                <?php endforeach;
            else: ?>
                <tr>
                    <td colspan="6" class="text-center"><?= esc($emptyMessage) ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>