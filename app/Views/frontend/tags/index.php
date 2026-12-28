<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Tag' => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => 'Semua Tag']]]) ?>

    <?= view('components/page_header', ['title' => $seo['title']]) ?>

    <?php if (!empty($tags)) : ?>
        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-5 sm:p-10 md:p-16">
                <div class="flex flex-wrap gap-2.5 sm:gap-4 justify-center">
                    <?php foreach ($tags as $tag) : ?>
                        <a href="<?= base_url('tag/' . esc($tag['slug'])) ?>"
                            class="inline-flex items-center min-h-11 px-4 sm:px-6 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 hover:bg-blue-800 hover:text-white hover:border-blue-900 transition-all group shadow-sm">
                            <i class="fa-solid fa-fw fa-tag mr-2.5 sm:mr-3 text-slate-400 group-hover:text-sky-300 transition-colors" aria-hidden="true"></i>
                            <span class="font-bold text-sm tracking-tight"><?= esc($tag['name']) ?></span>
                            <span class="ml-3 sm:ml-4 px-2 py-0.5 bg-slate-200 text-slate-600 text-[11px] font-black rounded-lg group-hover:bg-blue-900 group-hover:text-white transition-all">
                                <?= number_format($tag['post_count'] ?? 0, 0, ',', '.') ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php else : ?>
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-12 text-center max-w-xl mx-auto">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-5 text-slate-300">
                <i class="fa-solid fa-fw fa-tags text-2xl"></i>
            </div>
            <h2 class="text-xl font-black text-slate-900 mb-6 tracking-tight uppercase">Belum ada tag berita</h2>
            <a href="<?= base_url('/') ?>" class="inline-flex items-center h-11 px-6 bg-blue-800 text-white font-black uppercase tracking-widest text-xs rounded-xl hover:bg-blue-900 transition-all shadow-sm">
                <i class="fa-solid fa-fw fa-house mr-2"></i>Kembali ke Beranda
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>