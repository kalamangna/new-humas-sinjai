<?= $this->extend('layouts/frontend') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('rss-widget/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Panduan Widget' => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => 'Panduan Widget']]]) ?>

    <?= view('components/page_header', ['title' => 'Panduan Widget']) ?>

    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-5 sm:p-8 md:p-16">
                <!-- Description -->
                <section class="mb-10">
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.3em] mb-6 flex items-center border-b border-slate-50 pb-4">
                        <span class="w-2 h-6 bg-blue-800 mr-4 rounded-full"></span>Tentang Widget
                    </h2>
                    <p class="text-slate-600 font-medium leading-relaxed">
                        Pasang berita terbaru Humas Sinjai pada situs instansi pemerintah, media lokal, atau mitra. Widget responsif dan tersedia dalam tema terang serta gelap.
                    </p>
                </section>

                <!-- Installation -->
                <section class="mb-10">
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.3em] mb-8 flex items-center border-b border-slate-50 pb-4">
                        <span class="w-2 h-6 bg-blue-800 mr-4 rounded-full"></span>Langkah Pemasangan
                    </h2>
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-blue-50 text-blue-800 font-black rounded-xl flex items-center justify-center flex-shrink-0 mr-4 sm:mr-6 shadow-sm">1</div>
                            <p class="text-slate-600 font-bold mt-2 tracking-tight">Pilih tema widget terang atau gelap sesuai tampilan situs.</p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-blue-50 text-blue-800 font-black rounded-xl flex items-center justify-center flex-shrink-0 mr-4 sm:mr-6 shadow-sm">2</div>
                            <p class="text-slate-600 font-bold mt-2 tracking-tight">Salin kode HTML dan Script yang tersedia di bawah.</p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-10 h-10 bg-blue-50 text-blue-800 font-black rounded-xl flex items-center justify-center flex-shrink-0 mr-4 sm:mr-6 shadow-sm">3</div>
                            <p class="text-slate-600 font-bold mt-2 tracking-tight">Tempelkan kode tersebut pada bagian yang diinginkan di situs Anda.</p>
                        </div>
                    </div>
                </section>

                <!-- Code Embed -->
                <section class="mb-10 space-y-12">
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.3em] mb-8 flex items-center border-b border-slate-50 pb-4">
                        <span class="w-2 h-6 bg-blue-800 mr-4 rounded-full"></span>Kode Integrasi
                    </h2>

                    <!-- Light Theme -->
                    <div>
                        <h3 class="text-[11px] font-black text-slate-600 uppercase tracking-widest mb-4">A. Tema Terang</h3>
                        <div class="relative group">
                            <button type="button" class="copy-btn absolute top-4 right-4 inline-flex items-center min-h-10 px-4 py-2 bg-blue-800 text-white text-[11px] font-black uppercase tracking-widest rounded-lg opacity-100 lg:opacity-0 lg:group-hover:opacity-100 lg:focus-visible:opacity-100 lg:group-focus-within:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 transition-all shadow-lg" data-target="code-light">Salin Kode</button>
                            <pre id="code-light" class="bg-slate-50 border border-slate-200 rounded-2xl p-4 pt-14 sm:p-6 sm:pt-14 lg:pt-6 overflow-x-auto text-xs font-mono text-slate-700 leading-relaxed shadow-inner"><code>&lt;!-- Gaya Visual Widget --&gt;
&lt;link rel="stylesheet" href="https://humas.sinjaikab.go.id/v1/rss-widget/style.css"&gt;

&lt;!-- Kontainer Tampilan --&gt;
&lt;div id="humas-widget-light"&gt;&lt;/div&gt;

&lt;!-- Inisialisasi Script --&gt;
&lt;script src="https://humas.sinjaikab.go.id/v1/rss-widget/loader.js"
    data-container="humas-widget-light"
    data-limit="5"
    data-theme="light"
    data-title="BERITA SINJAI"&gt;
&lt;/script&gt;</code></pre>
                        </div>
                    </div>

                    <!-- Dark Theme -->
                    <div>
                        <h3 class="text-[11px] font-black text-slate-600 uppercase tracking-widest mb-4">B. Tema Gelap</h3>
                        <div class="relative group">
                            <button type="button" class="copy-btn absolute top-4 right-4 inline-flex items-center min-h-10 px-4 py-2 bg-blue-800 text-white text-[11px] font-black uppercase tracking-widest rounded-lg opacity-100 lg:opacity-0 lg:group-hover:opacity-100 lg:focus-visible:opacity-100 lg:group-focus-within:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 transition-all shadow-lg" data-target="code-dark">Salin Kode</button>
                            <pre id="code-dark" class="bg-slate-900 border border-slate-800 rounded-2xl p-4 pt-14 sm:p-6 sm:pt-14 lg:pt-6 overflow-x-auto text-xs font-mono text-slate-400 leading-relaxed shadow-inner"><code>&lt;!-- Gaya Visual Widget --&gt;
&lt;link rel="stylesheet" href="https://humas.sinjaikab.go.id/v1/rss-widget/style.css"&gt;

&lt;!-- Kontainer Tampilan --&gt;
&lt;div id="humas-widget-dark"&gt;&lt;/div&gt;

&lt;!-- Inisialisasi Script --&gt;
&lt;script src="https://humas.sinjaikab.go.id/v1/rss-widget/loader.js"
    data-container="humas-widget-dark"
    data-limit="5"
    data-theme="dark"
    data-title="BERITA SINJAI"&gt;
&lt;/script&gt;</code></pre>
                        </div>
                    </div>
                </section>

                <!-- Parameters -->
                <section class="mb-10">
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.3em] mb-8 flex items-center border-b border-slate-50 pb-4">
                        <span class="w-2 h-6 bg-blue-800 mr-4 rounded-full"></span>Konfigurasi Atribut Data
                    </h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm font-medium border-collapse table-auto">
                            <thead>
                                <tr class="text-slate-600 uppercase text-[11px] tracking-widest border-b border-slate-100">
                                    <th class="py-4 pr-6">Atribut</th>
                                    <th class="py-4 pr-6 text-center">Status</th>
                                    <th class="py-4">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 font-mono text-blue-800 font-bold whitespace-nowrap">data-container</td>
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 text-center whitespace-nowrap"><span class="px-2 py-1 bg-red-50 text-red-700 rounded text-[11px] font-black uppercase tracking-widest">Wajib</span></td>
                                    <td class="py-4 sm:py-6 min-w-[200px] text-slate-500 leading-relaxed font-medium">ID kontainer <code>&lt;div&gt;</code> tempat widget muncul.</td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 font-mono text-blue-800 font-bold whitespace-nowrap">data-limit</td>
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 text-center whitespace-nowrap"><span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-[11px] font-black uppercase tracking-widest">Opsional</span></td>
                                    <td class="py-4 sm:py-6 min-w-[200px] text-slate-500 leading-relaxed font-medium">Jumlah berita yang ditampilkan antara 1 sampai 10, bawaan 5.</td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 font-mono text-blue-800 font-bold whitespace-nowrap">data-theme</td>
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 text-center whitespace-nowrap"><span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-[11px] font-black uppercase tracking-widest">Opsional</span></td>
                                    <td class="py-4 sm:py-6 min-w-[200px] text-slate-500 leading-relaxed font-medium">Gunakan <code>light</code> atau <code>dark</code>.</td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 font-mono text-blue-800 font-bold whitespace-nowrap">data-title</td>
                                    <td class="py-4 sm:py-6 pr-4 sm:pr-6 text-center whitespace-nowrap"><span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-[11px] font-black uppercase tracking-widest">Opsional</span></td>
                                    <td class="py-4 sm:py-6 min-w-[200px] text-slate-500 leading-relaxed font-medium">Judul kustom yang tampil di bagian atas widget.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Live Preview -->
                <section>
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.3em] mb-8 flex items-center justify-center">
                        <span class="w-10 h-0.5 bg-slate-200 mr-4"></span>Pratinjau Langsung<span class="w-10 h-0.5 bg-slate-200 ml-4"></span>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                        <div class="space-y-6">
                            <p class="text-[11px] font-black text-slate-600 uppercase tracking-widest text-center">Pratinjau Tema Terang</p>
                            <div id="rss-widget-preview-light" class="shadow-2xl rounded-2xl overflow-hidden"></div>
                        </div>
                        <div class="space-y-6">
                            <p class="text-[11px] font-black text-slate-600 uppercase tracking-widest text-center">Pratinjau Tema Gelap</p>
                            <div id="rss-widget-preview-dark" class="shadow-2xl rounded-2xl overflow-hidden"></div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<!-- Live Preview Logic -->
<script src="<?= base_url('rss-widget/loader.js') ?>"
    data-container="rss-widget-preview-light"
    data-limit="5"
    data-theme="light">
</script>
<script src="<?= base_url('rss-widget/loader.js') ?>"
    data-container="rss-widget-preview-dark"
    data-limit="5"
    data-theme="dark">
</script>

<script>
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.copy-btn');
        if (!btn) return;
        const pre = document.getElementById(btn.getAttribute('data-target'));
        if (!pre) return;
        const originalText = btn.innerText;

        const showStatus = (label, addClass) => {
            btn.innerText = label;
            btn.classList.add(addClass);
            btn.classList.remove('bg-blue-800');
            setTimeout(() => {
                btn.innerText = originalText;
                btn.classList.remove(addClass);
                btn.classList.add('bg-blue-800');
            }, 2000);
        };

        navigator.clipboard.writeText(pre.innerText)
            .then(() => showStatus('Kode Disalin', 'bg-emerald-600'))
            .catch(() => showStatus('Gagal menyalin. Salin manual.', 'bg-red-600'));
    });
</script>

<?= $this->endSection() ?>