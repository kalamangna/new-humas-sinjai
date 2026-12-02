<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Kategori' => base_url('categories'),
    $category['name'] => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [
        ['label' => 'Semua Kategori', 'url' => base_url('categories')],
        ['label' => $category['name'] ?? 'Detail'],
    ]]) ?>

    <?= view('components/page_header', [
        'title'        => 'Kategori: ' . ($category['name'] ?? 'Kategori'),
        'subtitle'     => $category['description'] ?? null,
        'marginBottom' => 'mb-8',
    ]) ?>

    <?php if (!empty($childCategories)) : ?>
        <div class="flex flex-wrap gap-2 mb-10">
            <?php foreach ($childCategories as $child) : ?>
                <a href="<?= base_url('category/' . esc($child['slug'])) ?>" class="inline-flex items-center min-h-10 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:border-blue-800 hover:text-blue-800 transition-colors">
                    <?= esc($child['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Posts Grid -->
    <?php if (!empty($posts)) : ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach ($posts as $post) : ?>
                <?= view('components/post_card', ['post' => $post]) ?>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if (isset($pager) && $pager->getPageCount('posts') > 1) : ?>
            <div class="mt-10 md:mt-12 flex flex-col md:flex-row items-center justify-between gap-4 border-t-2 border-slate-100 pt-8 md:pt-12">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    Menampilkan <span class="text-slate-900"><?= number_format($pager->getCurrentPage('posts') * $pager->getPerPage('posts') - ($pager->getPerPage('posts') - 1), 0, ',', '.') ?>-<?= number_format(min($pager->getCurrentPage('posts') * $pager->getPerPage('posts'), $pager->getTotal('posts')), 0, ',', '.') ?></span> dari <span class="text-blue-800"><?= number_format($pager->getTotal('posts'), 0, ',', '.') ?></span> Berita
                </div>
                <div>
                    <?= $pager->links('posts', 'custom_pager') ?>
                </div>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-12 text-center max-w-xl mx-auto">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-5 text-slate-300">
                <i class="fa-solid fa-fw fa-folder-open text-2xl"></i>
            </div>
            <h2 class="text-xl font-black text-slate-900 mb-6 tracking-tight uppercase">Belum ada berita di kategori ini</h2>
            <a href="<?= base_url('categories') ?>" class="inline-flex items-center h-11 px-6 bg-blue-800 text-white font-black uppercase tracking-widest text-xs rounded-xl hover:bg-blue-900 transition-all shadow-sm">
                <i class="fa-solid fa-fw fa-folder-tree mr-2"></i>Lihat Semua Kategori
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>