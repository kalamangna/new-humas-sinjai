<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Kategori' => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => 'Semua Kategori']]]) ?>

    <?= view('components/page_header', ['title' => $seo['title']]) ?>

    <?php if (!empty($categories)) : ?>
        <div class="max-w-5xl mx-auto grid grid-cols-1 gap-12">
            <?php foreach ($categories as $category) : ?>
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <!-- Category Header -->
                    <div class="px-5 sm:px-8 py-5 sm:py-8 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center">
                            <div class="p-3 sm:p-4 bg-blue-800 text-white rounded-2xl shadow-lg shadow-blue-900/20 mr-4 sm:mr-6">
                                <i class="fa-solid fa-fw fa-folder-open text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight"><?= esc($category['name']) ?></h2>
                                <p class="text-[11px] font-bold text-slate-600 uppercase tracking-widest mt-1">Kategori Utama</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 sm:p-8 md:p-12">
                        <?php if (isset($subCategories[$category['id']])) : ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6">
                                <?php foreach ($subCategories[$category['id']] as $subCategory) : ?>
                                    <a href="<?= base_url('category/' . esc($subCategory['slug'])) ?>"
                                        class="flex items-center justify-between min-h-12 p-4 sm:p-5 bg-white border border-slate-100 rounded-2xl hover:border-blue-800 hover:shadow-xl hover:shadow-blue-900/5 transition-all group">
                                        <div class="flex items-center min-w-0">
                                            <i class="fa-solid fa-fw fa-folder text-slate-300 group-hover:text-blue-800 mr-3 sm:mr-4 transition-colors flex-shrink-0" aria-hidden="true"></i>
                                            <h3 class="font-bold text-slate-700 group-hover:text-slate-900 transition-colors line-clamp-2 leading-snug tracking-tight"><?= esc($subCategory['name']) ?></h3>
                                        </div>
                                        <div class="flex-shrink-0 ml-3 sm:ml-4 px-2.5 py-1 bg-slate-50 text-slate-600 text-[11px] font-black rounded-lg border border-slate-200 group-hover:bg-blue-50 group-hover:text-blue-800 group-hover:border-blue-100 transition-all">
                                            <?= number_format($subCategory['post_count'] ?? 0, 0, ',', '.') ?>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <div class="py-6 px-6 sm:px-8 border-2 border-dashed border-slate-200 rounded-2xl flex items-center justify-center text-slate-600 italic text-sm font-medium text-center">
                                Belum ada sub-kategori pada kategori ini.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-12 text-center max-w-xl mx-auto">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-5 text-slate-300">
                <i class="fa-solid fa-fw fa-folder-minus text-2xl"></i>
            </div>
            <h2 class="text-xl font-black text-slate-900 mb-6 tracking-tight uppercase">Belum ada kategori</h2>
            <a href="<?= base_url('/') ?>" class="inline-flex items-center h-11 px-6 bg-blue-800 text-white font-black uppercase tracking-widest text-xs rounded-xl hover:bg-blue-900 transition-all shadow-sm">
                <i class="fa-solid fa-fw fa-house mr-2"></i>Kembali ke Beranda
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>