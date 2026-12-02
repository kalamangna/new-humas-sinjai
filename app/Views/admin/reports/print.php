<?php
$reportTitle = $report_title ?? ('Laporan Bulanan - ' . format_date(($year ?? date('Y')) . '-' . ($month ?? date('m')) . '-01', 'month_year'));
$emptyMessage = $empty_message ?? 'Tidak ada berita untuk bulan ini.';
$dateFormat = $date_format ?? 'date_only';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($reportTitle) ?></title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 20px;
            font-size: 10px;
            color: #1e293b;
        }

        h3 {
            margin: 0 0 16px 0;
            font-size: 15px;
            font-weight: bold;
        }

        .summary {
            margin-bottom: 16px;
        }

        .summary p {
            margin: 0 0 4px 0;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        table {
            table-layout: fixed;
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        table,
        th,
        td {
            border: 1px solid #334155;
        }

        tr {
            page-break-inside: auto;
            page-break-after: auto;
        }

        tbody {
            page-break-inside: auto;
        }

        thead {
            display: table-header-group;
        }

        thead th {
            background-color: #f1f5f9;
            font-weight: bold;
        }

        tfoot {
            display: table-footer-group;
        }

        th,
        td {
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
            page-break-inside: auto;
        }

        td {
            word-wrap: break-word;
            overflow-wrap: break-word;
            word-break: break-word;
        }

        td a {
            word-break: break-all;
            color: #1d4ed8;
            text-decoration: none;
        }

        /* Lebar kolom tabel agar total tepat 100% */
        th:nth-child(1) {
            width: 5%;
        }

        th:nth-child(2) {
            width: 20%;
        }

        th:nth-child(3) {
            width: 37%;
        }

        th:nth-child(4) {
            width: 20%;
        }

        th:nth-child(5) {
            width: 8%;
        }

        th:nth-child(6) {
            width: 10%;
        }
    </style>

</head>

<body>

    <div>

        <h3 class="text-center"><?= esc($reportTitle) ?></h3>

        <div class="summary">
            <p><strong>Total Berita:</strong> <?= number_format($total_posts, 0, ',', '.') ?></p>
            <p><strong>Total Tampilan:</strong> <?= number_format($total_views, 0, ',', '.') ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Judul Berita</th>
                    <th>Konten Berita</th>
                    <th>Link Berita</th>
                    <th class="text-right">Total Tampilan</th>
                    <th>Tanggal Publikasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($posts)):
                    $i = 1;
                    foreach ($posts as $post): ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <td><strong><?= esc($post['title']) ?></strong></td>
                            <td>
                                <?= esc(word_limiter(trim(preg_replace('/\s+/', ' ', strip_tags($post['content'] ?? ''))), 100)) ?>
                            </td>
                            <td>
                                <?php $postUrl = base_url('post/' . esc($post['slug'] ?? '')); ?>
                                <a href="<?= $postUrl ?>" target="_blank" rel="noopener noreferrer"><?= $postUrl ?></a>
                            </td>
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

    </div>

</body>

</html>