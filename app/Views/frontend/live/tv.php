<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Sinjai TV' => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => 'Sinjai TV']]]) ?>

    <?= view('components/page_header', ['title' => $title]) ?>

    <div class="max-w-5xl mx-auto mb-10 px-2 sm:px-0">
        <!-- Main Player -->
        <div class="bg-slate-900 rounded-3xl shadow-2xl border border-slate-800 overflow-hidden relative group ring-1 ring-white/10">

            <!-- Live Section Wrapper -->
            <div id="live-section" class="aspect-video w-full bg-black relative">
                <?php if ($is_live && !empty($stream_url)) : ?>
                    <!-- Facebook Live Embed -->
                    <iframe id="facebook-live-iframe" src="<?= esc($stream_url) ?>"
                            class="absolute inset-0 w-full h-full"
                            style="border:none;overflow:hidden"
                            scrolling="no"
                            frameborder="0"
                            allowfullscreen="true"
                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                            aria-label="Siaran Langsung Sinjai TV"
                            tabindex="0">
                    </iframe>
                <?php else : ?>
                    <!-- Overlay -->
                    <div id="live-overlay" class="absolute inset-0 bg-black bg-opacity-70 flex flex-col items-center justify-center">
                        <span class="text-white text-2xl md:text-4xl font-bold uppercase tracking-wide">OFF AIR</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- No more specific JavaScript for overlay or button control -->
<?= $this->endSection() ?>