<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Hubungi Kami' => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => 'Hubungi Kami']]]) ?>

    <?= view('components/page_header', ['title' => 'Hubungi Kami']) ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 mb-8">
        <!-- Contact Info Cards -->
        <div class="lg:col-span-5 space-y-8">
            <!-- Address Card -->
            <div class="bg-white p-5 sm:p-8 rounded-3xl border border-slate-200 shadow-sm flex items-start group hover:border-blue-800 transition-all duration-300">
                <div class="w-14 h-14 bg-blue-50 text-blue-800 rounded-2xl flex items-center justify-center flex-shrink-0 mr-4 sm:mr-6 group-hover:bg-blue-800 group-hover:text-white transition-all duration-300 shadow-sm">
                    <i class="fa-solid fa-fw fa-map-marker-alt text-xl"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-[11px] font-black text-slate-600 uppercase tracking-widest mb-3">Alamat Kantor</h2>
                    <p class="text-slate-900 font-bold leading-relaxed tracking-tight text-base sm:text-lg break-words">
                        <?= esc(get_setting('contact_address')) ?>
                    </p>
                </div>
            </div>

            <!-- Email Card -->
            <div class="bg-white p-5 sm:p-8 rounded-3xl border border-slate-200 shadow-sm flex items-start group hover:border-blue-800 transition-all duration-300">
                <div class="w-14 h-14 bg-blue-50 text-blue-800 rounded-2xl flex items-center justify-center flex-shrink-0 mr-4 sm:mr-6 group-hover:bg-blue-800 group-hover:text-white transition-all duration-300 shadow-sm">
                    <i class="fa-solid fa-fw fa-envelope text-xl"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-[11px] font-black text-slate-600 uppercase tracking-widest mb-3">Email Resmi</h2>
                    <p class="text-slate-900 font-bold leading-relaxed tracking-tight text-base sm:text-lg break-all">
                        <?= esc(get_setting('contact_email')) ?>
                    </p>
                    <p class="text-slate-500 text-xs mt-1 font-medium uppercase tracking-wider">Layanan surat elektronik setiap hari</p>
                </div>
            </div>

            <!-- Social Card -->
            <div class="bg-white p-5 sm:p-8 rounded-3xl border border-slate-200 shadow-sm flex items-start group hover:border-blue-800 transition-all duration-300">
                <div class="w-14 h-14 bg-blue-50 text-blue-800 rounded-2xl flex items-center justify-center flex-shrink-0 mr-4 sm:mr-6 group-hover:bg-blue-800 group-hover:text-white transition-all duration-300 shadow-sm">
                    <i class="fa-solid fa-fw fa-share-nodes text-xl"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-[11px] font-black text-slate-600 uppercase tracking-widest mb-3">Koneksi Digital</h2>
                    <?= view('components/social_links', [
                        'links' => [
                            'facebook'  => get_setting('social_facebook'),
                            'instagram' => get_setting('social_instagram'),
                            'youtube'   => get_setting('social_youtube'),
                            'tiktok'    => get_setting('social_tiktok'),
                            'twitter'   => get_setting('social_twitter'),
                        ],
                        'variant' => 'light',
                        'containerClass' => 'flex flex-wrap gap-3 mt-2',
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="lg:col-span-7">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden h-full min-h-[320px] sm:min-h-[450px] relative">
                <iframe src="<?= esc(get_setting('contact_map_embed')) ?>"
                    title="Peta Lokasi Kantor"
                    class="absolute inset-0 w-full h-full border-0 grayscale opacity-80"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <div class="absolute bottom-4 right-4 sm:bottom-6 sm:right-6">
                    <a href="<?= esc(get_setting('contact_map_link')) ?>" target="_blank" rel="noopener noreferrer" class="min-h-11 px-6 py-3 bg-blue-800 text-white font-black text-[11px] uppercase tracking-widest rounded-xl shadow-xl hover:bg-blue-900 transition-all inline-flex items-center">
                        <i class="fa-solid fa-fw fa-directions mr-2 text-base" aria-hidden="true"></i>Buka Navigasi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Complaint Section -->
    <div class="bg-slate-900 rounded-3xl p-6 sm:p-12 md:p-20 text-center">
        <div>
            <h2 class="text-2xl md:text-4xl font-black text-white mb-6 tracking-tight uppercase">Punya Pengaduan atau Aspirasi?</h2>
            <p class="text-slate-400 mb-8 max-w-2xl mx-auto font-medium leading-relaxed">Gunakan Layanan Aspirasi dan Pengaduan Online Rakyat untuk menyampaikan aspirasi atau pengaduan secara langsung kepada instansi berwenang.</p>
            <a href="https://lapor.go.id/" target="_blank" rel="noopener noreferrer" class="inline-block bg-white p-5 rounded-2xl hover:shadow-2xl hover:shadow-blue-900/40 transition-all hover:-translate-y-1">
                <img loading="lazy" src="<?= base_url('lapor.png') ?>" alt="Layanan Pengaduan SP4N-LAPOR!" class="h-16 w-auto">
            </a>
            <p class="mt-8 text-blue-500 font-black text-[10px] uppercase tracking-widest italic">#BeraniLAPORUntukPerubahan</p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>