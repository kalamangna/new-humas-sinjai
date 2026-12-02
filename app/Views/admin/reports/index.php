<?= $this->extend('layouts/admin') ?>

<?= $this->section('page_title') ?>Laporan<?= $this->endSection() ?>

<?= $this->section('page_actions') ?>
<?php
$isDaily = ($mode ?? 'monthly') === 'daily';
$monthPad = !$isDaily ? str_pad((string) $month, 2, '0', STR_PAD_LEFT) : '';
$downloadUrl = $isDaily
    ? base_url("admin/reports/download-daily-pdf/{$date}")
    : base_url("admin/reports/download-pdf/{$year}/{$monthPad}");
?>
<div class="flex flex-wrap items-center gap-2 sm:gap-3 w-full sm:w-auto">
    <!-- Mode Switcher -->
    <div class="inline-flex h-10 p-1 bg-slate-100 border border-slate-200 rounded-lg">
        <a href="<?= base_url('admin/reports') ?>" class="inline-flex items-center px-3 rounded-md text-xs font-bold uppercase tracking-wider transition-all <?= !$isDaily ? 'bg-blue-800 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' ?>">
            Bulanan
        </a>
        <a href="<?= base_url('admin/reports/daily') ?>" class="inline-flex items-center px-3 rounded-md text-xs font-bold uppercase tracking-wider transition-all <?= $isDaily ? 'bg-blue-800 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' ?>">
            Harian
        </a>
    </div>

    <?php if ($isDaily): ?>
        <input type="date" id="date-select" value="<?= esc($date) ?>" min="<?= esc($minDate) ?>" max="<?= esc($today) ?>" aria-label="Pilih tanggal laporan" class="h-10 bg-white border border-slate-200 rounded-lg text-xs font-bold uppercase tracking-wider px-3 sm:px-4 focus:ring-2 focus:ring-blue-800 outline-none shadow-sm transition-all text-slate-700 flex-1 sm:flex-initial">
    <?php else: ?>
        <!-- Year Select -->
        <select id="year-select" aria-label="Pilih tahun laporan" class="h-10 bg-white border border-slate-200 rounded-lg text-xs font-bold uppercase tracking-wider px-3 sm:px-4 focus:ring-2 focus:ring-blue-800 outline-none shadow-sm transition-all text-slate-700 flex-1 sm:flex-initial">
            <?php for($y = $maxYear; $y >= $minYear; $y--): ?>
                <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>

        <!-- Month Select -->
        <select id="month-select" aria-label="Pilih bulan laporan" class="h-10 bg-white border border-slate-200 rounded-lg text-xs font-bold uppercase tracking-wider px-3 sm:px-4 focus:ring-2 focus:ring-blue-800 outline-none shadow-sm transition-all text-slate-700 flex-1 sm:flex-initial">
            <?php 
            $limitMonth = ($year == $currentYear) ? $currentMonth : 12;
            for($m = 1; $m <= $limitMonth; $m++): 
                $mPad = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
            ?>
                <option value="<?= $mPad ?>" <?= $m == $month ? 'selected' : '' ?>>
                    <?= format_date($year . '-' . $mPad . '-01', 'month_only') ?>
                </option>
            <?php endfor; ?>
        </select>
    <?php endif; ?>

    <?php if (!empty($posts)): ?>
        <button type="button" id="download-pdf-btn" data-url="<?= $downloadUrl ?>" class="inline-flex items-center justify-center h-10 px-4 bg-rose-600 text-white font-bold text-xs uppercase tracking-widest rounded-lg hover:bg-rose-700 transition-all shadow-lg shadow-rose-900/20 w-full sm:w-auto">
            <i class="fa-solid fa-fw fa-file-pdf mr-2" id="btn-icon"></i>
            <span id="loading-spinner" class="hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin mr-2"></span>
            <span id="btn-label">Lihat Laporan PDF</span>
        </button>
    <?php else: ?>
        <button type="button" disabled aria-disabled="true" class="inline-flex items-center justify-center h-10 px-4 bg-slate-200 text-slate-400 font-bold text-xs uppercase tracking-widest rounded-lg cursor-not-allowed opacity-75 w-full sm:w-auto">
            <i class="fa-solid fa-fw fa-file-pdf mr-2"></i>
            Lihat Laporan PDF
        </button>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="bg-white rounded-2xl sm:rounded-[2.5rem] shadow-sm border border-slate-200 overflow-hidden mb-8 sm:mb-10">
    <!-- Header -->
    <div class="px-5 sm:px-8 py-6 sm:py-10 bg-slate-50 border-b border-slate-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h3 class="text-xs font-black text-blue-800 uppercase tracking-[0.3em] mb-2 sm:mb-3 flex items-center">
                    <span class="w-2 h-6 bg-blue-800 mr-3 sm:mr-4 rounded-full"></span>ARSIP BERITA
                </h3>
                <h2 class="text-xl sm:text-2xl md:text-3xl font-black text-slate-900 tracking-tight">
                    <?= $isDaily ? 'Laporan Harian - ' . format_date($date, 'date_only') : 'Laporan Bulanan - ' . format_date($year . '-' . $monthPad . '-01', 'month_year') ?>
                </h2>
            </div>
            <div class="bg-white px-5 sm:px-6 py-3 sm:py-4 rounded-2xl border border-slate-200 shadow-sm text-center md:text-right">
                <p class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Berita</p>
                <h4 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tighter"><?= number_format(count($posts), 0, ',', '.') ?> <span class="text-xs sm:text-sm font-bold text-slate-400 uppercase">Berita</span></h4>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black text-slate-500 uppercase tracking-widest">
                    <th class="px-4 sm:px-8 py-3 sm:py-5">Judul</th>
                    <th class="px-4 sm:px-8 py-3 sm:py-5">Ringkasan</th>
                    <th class="px-4 sm:px-8 py-3 sm:py-5">Dilihat</th>
                    <th class="px-4 sm:px-8 py-3 sm:py-5">Tanggal</th>
                    <th class="px-4 sm:px-8 py-3 sm:py-5 text-right w-1">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-4 sm:px-8 py-4 sm:py-6">
                                <div class="font-bold text-slate-900 tracking-tight text-xs leading-relaxed max-w-xs group-hover:text-blue-800 transition-colors">
                                    <?= esc($post['title']) ?>
                                </div>
                            </td>
                            <td class="px-4 sm:px-8 py-4 sm:py-6">
                                <p class="text-[10px] text-slate-500 leading-relaxed max-w-sm line-clamp-2 font-medium">
                                    <?= word_limiter(strip_tags($post['content']), 20) ?>
                                </p>
                            </td>
                            <td class="px-4 sm:px-8 py-4 sm:py-6">
                                <span class="px-3 py-1 bg-blue-50 text-blue-800 text-[10px] font-black rounded-lg border border-blue-100 whitespace-nowrap">
                                    <?= number_format($post['views'] ?? 0, 0, ',', '.') ?> Dilihat
                                </span>
                            </td>
                            <td class="px-4 sm:px-8 py-4 sm:py-6 text-[10px] font-bold text-slate-500 uppercase tracking-widest whitespace-nowrap">
                                <?= format_date($post['published_at'], $isDaily ? 'full' : 'date_only') ?>
                            </td>
                            <td class="px-4 sm:px-8 py-4 sm:py-6 text-right">
                                <a href="<?= base_url('post/' . esc($post['slug'] ?? '')) ?>" target="_blank" rel="noopener noreferrer" aria-label="Lihat berita" title="Lihat berita" class="inline-flex items-center p-2 bg-slate-100 text-slate-400 hover:text-blue-800 hover:bg-blue-50 rounded-lg transition-all shadow-sm">
                                    <i class="fa-solid fa-fw fa-up-right-from-square text-xs"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-8 py-24 text-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-200">
                                <i class="fa-solid fa-fw fa-inbox text-3xl"></i>
                            </div>
                            <h4 class="text-sm font-black text-slate-400 uppercase tracking-widest">Kosong</h4>
                            <p class="text-xs text-slate-400 mt-2"><?= $isDaily ? 'Tidak ada berita pada tanggal ini.' : 'Tidak ada berita pada periode ini.' ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    <?php if ($isDaily): ?>
        const dateSelect = document.getElementById('date-select');
        if (dateSelect) {
            dateSelect.addEventListener('change', function() {
                if (this.value) {
                    window.location.href = `<?= base_url('admin/reports/daily') ?>/${this.value}`;
                }
            });
        }
    <?php else: ?>
        const yearSelect = document.getElementById('year-select');
        const monthSelect = document.getElementById('month-select');
        const currentYear = <?= (int) $currentYear ?>;
        const currentMonth = <?= (int) $currentMonth ?>;

        function handleFilterChange() {
            const year = parseInt(yearSelect.value, 10);
            let month = parseInt(monthSelect.value, 10);

            // Pastikan bulan tidak melebihi bulan berjalan saat berpindah ke tahun berjalan
            if (year === currentYear && month > currentMonth) {
                month = currentMonth;
            }

            const monthPad = String(month).padStart(2, '0');
            window.location.href = `<?= base_url('admin/reports') ?>/${year}/${monthPad}`;
        }

        yearSelect.addEventListener('change', handleFilterChange);
        monthSelect.addEventListener('change', handleFilterChange);
    <?php endif; ?>

    document.addEventListener('DOMContentLoaded', function() {
        const downloadBtn = document.getElementById('download-pdf-btn');
        const loadingSpinner = document.getElementById('loading-spinner');
        const btnIcon = document.getElementById('btn-icon');
        const btnLabel = document.getElementById('btn-label');

        if (!downloadBtn) {
            return;
        }

        downloadBtn.addEventListener('click', async function() {
            const pdfUrl = downloadBtn.dataset.url;
            if (!pdfUrl || downloadBtn.disabled) {
                return;
            }

            downloadBtn.disabled = true;
            downloadBtn.classList.add('opacity-50', 'cursor-not-allowed');
            btnIcon.classList.add('hidden');
            loadingSpinner.classList.remove('hidden');
            btnLabel.textContent = 'Memuat PDF...';

            // Buka tab baru secara sinkron saat klik agar tidak diblokir popup blocker
            const previewTab = window.open('about:blank', '_blank');
            if (previewTab && !previewTab.closed) {
                previewTab.document.title = 'Memuat Pratinjau Laporan PDF...';
                previewTab.document.body.innerHTML = '<p style="font-family: sans-serif; color: #334155; padding: 24px;">Sedang menyiapkan pratinjau laporan PDF...</p>';
            }

            try {
                const response = await fetch(pdfUrl, { credentials: 'same-origin' });
                const contentType = response.headers.get('content-type') || '';

                if (!response.ok || !contentType.includes('application/pdf')) {
                    throw new Error('Respons server bukan berkas PDF.');
                }

                const blob = await response.blob();
                const blobUrl = URL.createObjectURL(blob);

                if (previewTab && !previewTab.closed) {
                    previewTab.location.href = blobUrl;
                } else {
                    window.location.href = pdfUrl;
                }

                setTimeout(() => URL.revokeObjectURL(blobUrl), 60000);
            } catch (error) {
                if (previewTab && !previewTab.closed) {
                    previewTab.close();
                }
                alert('Gagal memuat pratinjau laporan PDF. Silakan coba lagi.');
            } finally {
                downloadBtn.disabled = false;
                downloadBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                btnIcon.classList.remove('hidden');
                loadingSpinner.classList.add('hidden');
                btnLabel.textContent = 'Lihat Laporan PDF';
            }
        });
    });
</script>

<?= $this->endSection() ?>