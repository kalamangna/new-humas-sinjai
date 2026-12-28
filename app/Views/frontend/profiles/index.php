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

                        <?php
                        if ($groupName === 'Kepala OPD') {
                            $institutionLabel = 'OPD';
                        } elseif ($groupName === 'Camat') {
                            $institutionLabel = 'Kecamatan';
                        } elseif ($groupName === 'Lurah') {
                            $institutionLabel = 'Kelurahan';
                        } elseif ($groupName === 'Kepala Desa') {
                            $institutionLabel = 'Desa';
                        } else {
                            $institutionLabel = 'Instansi';
                        }
                        $showKecamatan = ($groupName === 'Kepala Desa' || $groupName === 'Lurah');
                        ?>

                        <!-- Kartu Ringkas Mobile -->
                        <div class="md:hidden space-y-3">
                            <?php $mobileNo = 1; foreach ($profiles as $profile) :
                                $imgPath = $profile['image'] ?? '';
                                $imgSrc = filter_var($imgPath, FILTER_VALIDATE_URL) ? $imgPath : (!empty($imgPath) ? base_url($imgPath) : '');
                            ?>
                                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex items-start gap-3.5">
                                    <?php if (!empty($imgSrc)) : ?>
                                        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-slate-100 flex-shrink-0">
                                            <img loading="lazy" decoding="async" src="<?= $imgSrc ?>" alt="<?= esc($profile['name'] ?: $profile['position']) ?>" width="48" height="48" class="w-full h-full object-cover">
                                        </div>
                                    <?php else : ?>
                                        <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 text-xs font-black flex items-center justify-center flex-shrink-0"><?= $mobileNo ?></span>
                                    <?php endif; ?>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-bold text-slate-900 leading-snug break-words"><?= $profile['name'] ? esc($profile['name']) : '-' ?></h3>
                                        <p class="text-sm text-slate-600 font-medium mt-0.5 leading-snug"><?= esc($profile['position'] ?? '-') ?></p>
                                        <div class="flex flex-wrap gap-2 mt-2.5">
                                            <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg text-[11px] font-semibold border border-slate-200">
                                                <?= esc($institutionLabel) ?>: <?= esc($profile['institution'] ?? '-') ?>
                                            </span>
                                            <?php if ($showKecamatan) : ?>
                                                <span class="px-2.5 py-1 bg-blue-50 text-blue-900 rounded-lg text-[11px] font-bold uppercase tracking-wider border border-blue-100">
                                                    <?= esc($profile['kecamatan'] ?? '-') ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php $mobileNo++; endforeach; ?>
                        </div>

                        <!-- Tabel Desktop & Tablet -->
                        <div class="hidden md:block bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse table-auto">
                                    <thead>
                                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-black text-slate-600 uppercase tracking-widest">
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap text-center w-1">No</th>
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap">Nama Pejabat</th>
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap">Jabatan</th>
                                            <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap"><?= esc($institutionLabel) ?></th>
                                            <?php if ($showKecamatan) : ?>
                                                <th class="px-4 sm:px-6 md:px-8 py-3.5 sm:py-5 whitespace-nowrap">Kecamatan</th>
                                            <?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        <?php $no = 1; foreach ($profiles as $profile) : ?>
                                            <tr class="hover:bg-slate-50 transition-colors group">
                                                <td class="px-4 sm:px-6 md:px-8 py-4 sm:py-6 text-center text-sm font-black text-slate-600 w-1">
                                                    <?= $no++ ?>
                                                </td>
                                                <td class="px-4 sm:px-6 md:px-8 py-4 sm:py-6">
                                                    <?php
                                                    $imgPath = $profile['image'] ?? '';
                                                    $imgSrc = filter_var($imgPath, FILTER_VALIDATE_URL) ? $imgPath : (!empty($imgPath) ? base_url($imgPath) : '');
                                                    ?>
                                                    <?php if (!empty($imgSrc)) : ?>
                                                        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-slate-100 mb-2">
                                                            <img loading="lazy" decoding="async" src="<?= $imgSrc ?>" alt="<?= esc($profile['name'] ?: $profile['position']) ?>" width="48" height="48" class="w-full h-full object-cover">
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