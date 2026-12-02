<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    $seo['title'] => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => $seo['title']]]]) ?>

    <?= view('components/page_header', ['title' => $seo['title']]) ?>

    <?php
    $hasData = false;
    foreach ($groupedProfiles as $profiles) {
        if (!empty($profiles)) {
            $hasData = true;
            break;
        }
    }
    ?>

    <?php if ($hasData) : ?>
        <div class="max-w-5xl mx-auto">
            <?php
            foreach ($groupedProfiles as $groupName => $profiles) :
                if (!empty($profiles)) : ?>
                    <div class="mb-10">
                        <div class="flex items-center mb-8">
                            <span class="w-2 h-10 bg-blue-800 mr-5 rounded-full"></span>
                            <h2 class="text-2xl font-black text-slate-900 tracking-tight"><?= esc($groupName) ?></h2>
                        </div>

                        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse table-auto">
                                    <thead>
                                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-black text-slate-500 uppercase tracking-widest">
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap text-center w-1">No</th>
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap">Nama Pejabat</th>
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap">Jabatan</th>
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap">
                                                <?php
                                                if ($groupName == 'Kepala OPD') echo 'OPD';
                                                elseif ($groupName == 'Camat') echo 'Kecamatan';
                                                elseif ($groupName == 'Lurah') echo 'Kelurahan';
                                                elseif ($groupName == 'Kepala Desa') echo 'Desa';
                                                else echo 'Instansi';
                                                ?>
                                            </th>
                                            <?php if ($groupName == 'Kepala Desa' || $groupName == 'Lurah') : ?>
                                                <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap">Kecamatan</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <?php $no = 1; foreach ($profiles as $profile) : ?>
                                            <tr class="hover:bg-slate-50 transition-colors group">
                                                <td class="px-4 sm:px-6 md:px-8 py-4 sm:py-6 text-center text-sm font-black text-slate-400 w-1">
                                                    <?= $no++ ?>
                                                </td>
                                                <td class="px-4 sm:px-6 md:px-8 py-4 sm:py-6">
                                                    <?php
                                                    $imgPath = $profile['image'] ?? '';
                                                    $imgSrc = filter_var($imgPath, FILTER_VALIDATE_URL) ? $imgPath : (!empty($imgPath) ? base_url($imgPath) : '');
                                                    ?>
                                                    <?php if (!empty($imgSrc)) : ?>
                                                        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-slate-100 mb-2">
                                                            <img loading="lazy" src="<?= $imgSrc ?>" alt="<?= esc($profile['name'] ?: $profile['position']) ?>" class="w-full h-full object-cover">
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="font-bold text-slate-900 group-hover:text-blue-800 transition-colors whitespace-nowrap"><?= $profile['name'] ? esc($profile['name']) : '-' ?></div>
                                                </td>
                                                <td class="px-4 sm:px-6 md:px-8 py-4 sm:py-6 text-sm text-slate-600 font-medium leading-relaxed whitespace-nowrap">
                                                    <?= esc($profile['position'] ?? '-') ?>
                                                </td>
                                                <td class="px-4 sm:px-6 md:px-8 py-4 sm:py-6 text-sm text-slate-600 font-medium whitespace-nowrap">
                                                    <span class="px-3 py-1 bg-slate-100 rounded-lg text-xs border border-slate-200">
                                                        <?= esc($profile['institution'] ?? '-') ?>
                                                    </span>
                                                </td>
                                                <?php if ($groupName == 'Kepala Desa' || $groupName == 'Lurah') : ?>
                                                    <td class="px-4 sm:px-6 md:px-8 py-4 sm:py-6 text-sm text-slate-600 font-medium whitespace-nowrap">
                                                        <span class="px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-bold text-slate-500 uppercase tracking-widest border border-slate-200">
                                                            <?= esc($profile['kecamatan'] ?? '-') ?>
                                                        </span>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-12 text-center max-w-xl mx-auto">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-5 text-slate-300">
                <i class="fa-solid fa-fw fa-users-slash text-2xl"></i>
            </div>
            <h2 class="text-xl font-black text-slate-900 mb-6 tracking-tight uppercase">Data profil pejabat belum tersedia</h2>
            <a href="<?= base_url('/') ?>" class="inline-flex items-center h-11 px-6 bg-blue-800 text-white font-black uppercase tracking-widest text-xs rounded-xl hover:bg-blue-900 transition-all shadow-sm">
                <i class="fa-solid fa-fw fa-house mr-2"></i>Kembali ke Beranda
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>