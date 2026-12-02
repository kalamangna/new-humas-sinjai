<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Pencarian' => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => 'Hasil Pencarian']]]) ?>

    <?= view('components/page_header', [
        'title' => 'Pencarian Berita',
        'subtitleHtml' => !empty($query)
            ? 'Menampilkan hasil untuk kata kunci: <span class="text-blue-800 font-black italic">"' . esc($query) . '"</span>'
            : 'Silakan masukkan kata kunci untuk memulai pencarian.',
    ]) ?>

    <?php if (!empty($posts)) : ?>
        <!-- Info Alert -->
        <div class="bg-blue-50 border-l-4 border-blue-800 p-4 sm:p-6 mb-8 rounded-r-2xl shadow-sm flex items-center">
            <div class="bg-blue-800 p-2 rounded-lg mr-3.5 sm:mr-5 flex-shrink-0 shadow-lg shadow-blue-900/20">
                <i class="fa-solid fa-fw fa-circle-info text-white text-xl"></i>
            </div>
            <p class="text-slate-700 font-bold uppercase tracking-wider text-[11px]">
                Ditemukan <span class="text-blue-800 text-lg mx-1"><?= number_format(count($posts), 0, ',', '.') ?></span> Berita yang relevan dengan pencarian anda.
            </p>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach ($posts as $post) : ?>
                <?= view('components/post_card', ['post' => $post]) ?>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if (isset($pager) && $pager->getPageCount() > 1) : ?>
            <div class="mt-10 md:mt-12 flex flex-col md:flex-row items-center justify-between gap-4 border-t-2 border-slate-100 pt-8 md:pt-12">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    Menampilkan <span class="text-slate-900"><?= number_format($pager->getCurrentPage() * $pager->getPerPage() - ($pager->getPerPage() - 1), 0, ',', '.') ?>-<?= number_format(min($pager->getCurrentPage() * $pager->getPerPage(), $pager->getTotal()), 0, ',', '.') ?></span> dari <span class="text-blue-800"><?= number_format($pager->getTotal(), 0, ',', '.') ?></span> Berita
                </div>
                <div>
                    <?= $pager->links('default', 'custom_pager') ?>
                </div>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <!-- No Results -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-12 text-center max-w-xl mx-auto">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-5 text-slate-300">
                <i class="fa-solid fa-fw fa-magnifying-glass-minus text-2xl"></i>
            </div>
            <h2 class="text-xl font-black text-slate-900 mb-3 tracking-tight uppercase">Tidak ada berita untuk "<?= esc($query) ?>"</h2>
            <p class="text-slate-500 text-sm mb-6 leading-relaxed font-medium">
                Gunakan kata kunci yang lebih singkat atau telusuri daftar berita melalui beranda.
            </p>
            <a href="<?= base_url('/') ?>" class="inline-flex items-center h-11 px-6 bg-blue-800 text-white font-black uppercase tracking-widest text-xs rounded-xl hover:bg-blue-900 transition-all shadow-sm">
                <i class="fa-solid fa-fw fa-house mr-2"></i>Kembali ke Beranda
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>