<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_news($post) ?>
<?= generate_schema_breadcrumb([
    'Berita' => base_url('posts'),
    $post['title'] => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [
        ['label' => 'Berita', 'url' => base_url('posts')],
        ['label' => $post['title']],
    ]]) ?>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
        <!-- Main Content -->
        <div class="lg:col-span-8">
            <article class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
                <!-- Post Header -->
                <div class="p-5 sm:p-8 md:p-12">
                    <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-slate-900 leading-snug md:leading-tight mb-8 tracking-tight">
                        <?= esc($post['title']) ?>
                    </h1>

                    <!-- Post Meta -->
                    <div class="flex flex-wrap items-center gap-3 sm:gap-6 text-[11px] font-black uppercase tracking-widest text-slate-600 mb-6 sm:mb-10 pb-6 sm:pb-8 border-b border-slate-200">
                        <div class="flex items-center">
                            <i class="fa-regular fa-fw fa-calendar-days mr-2 text-blue-700" aria-hidden="true"></i>
                            <span>
                                <?php
                                $dateField = $post['published_at'] ?: ($post['created_at'] ?: date('Y-m-d'));
                                echo format_date($dateField, 'date_only');
                                ?>
                            </span>
                        </div>

                        <?php if (!empty($post['author_name'])) : ?>
                            <div class="flex items-center">
                                <i class="fa-regular fa-fw fa-user mr-2 text-blue-700" aria-hidden="true"></i>
                                <span><?= esc($post['author_name']) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($post['views'])) : ?>
                            <div class="flex items-center">
                                <i class="fa-regular fa-fw fa-eye mr-2 text-blue-700" aria-hidden="true"></i>
                                <span><?= number_format($post['views'], 0, ',', '.') ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($post['categories'])) : ?>
                            <div class="flex items-center flex-wrap gap-2">
                                <i class="fa-regular fa-fw fa-folder mr-2 text-blue-700" aria-hidden="true"></i>
                                <?php foreach ($post['categories'] as $category) : ?>
                                    <a href="<?= base_url('category/' . esc($category['slug'])) ?>"
                                        class="inline-flex items-center min-h-10 px-3.5 py-2 bg-blue-50 text-blue-800 font-black rounded-md hover:bg-blue-800 hover:text-white transition-all">
                                        <?= esc($category['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($post['thumbnail'])) : ?>
                        <?php
                        $thumbPath = $post['thumbnail'];
                        $sourcePath = $thumbPath;

                        if (!filter_var($thumbPath, FILTER_VALIDATE_URL)) {
                            $highResCandidate = str_replace('thumbnails', 'posts', $thumbPath);
                            if ($highResCandidate !== $thumbPath && is_file(FCPATH . ltrim($highResCandidate, '/'))) {
                                $sourcePath = $highResCandidate;
                            }
                        }

                        $imageSrcMobile = getOptimizedImageUrl($sourcePath, 640);
                        $imageSrcDesktop = getOptimizedImageUrl($sourcePath, 1280);
                        ?>
                        <figure class="mb-8">
                            <img fetchpriority="high" decoding="async"
                                 src="<?= $imageSrcDesktop ?>"
                                 srcset="<?= $imageSrcMobile ?> 640w, <?= $imageSrcDesktop ?> 1280w"
                                 sizes="(max-width: 768px) 100vw, 800px"
                                 class="w-full h-auto rounded-2xl shadow-2xl border border-slate-100" alt="<?= esc($post['title']) ?>" width="1280" height="720">
                            <?php if (!empty($post['thumbnail_caption'])) : ?>
                                <figcaption class="mt-5 text-center text-xs text-slate-500 italic font-medium">
                                    <i class="fa-solid fa-fw fa-camera mr-2 opacity-50" aria-hidden="true"></i><?= esc($post['thumbnail_caption']) ?>
                                </figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endif; ?>

                    <!-- Post Content -->
                    <div class="overflow-x-auto">
                        <div class="prose prose-slate lg:prose-xl max-w-prose mx-auto prose-headings:text-slate-900 prose-headings:font-black prose-a:text-blue-800 prose-a:font-bold prose-img:rounded-2xl prose-img:w-full prose-p:text-slate-600 prose-p:leading-relaxed prose-p:font-medium break-words">
                            <?= $post['content'] ?>
                        </div>
                    </div>

                    <!-- Share Section -->
                    <div class="mt-10 pt-10 border-t border-slate-100">
                        <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.2em] mb-6 flex items-center">
                            <i class="fa-solid fa-fw fa-share-nodes mr-3 text-blue-800" aria-hidden="true"></i>Bagikan Berita
                        </h2>
                        <div class="flex flex-wrap gap-3">
                            <?php
                            $share_url = current_url();
                            $buildShareUrl = static function (string $source) use ($share_url): string {
                                $separator = str_contains($share_url, '?') ? '&' : '?';
                                return $share_url . $separator . http_build_query([
                                    'utm_source'   => $source,
                                    'utm_medium'   => 'social',
                                    'utm_campaign' => 'share',
                                ]);
                            };
                            ?>

                            <!-- WhatsApp -->
                            <a href="https://api.whatsapp.com/send?text=<?= rawurlencode($post['title'] . ' ' . $buildShareUrl('whatsapp')) ?>" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center min-h-10 px-4 sm:px-5 py-2.5 bg-emerald-600 text-white font-bold text-[10px] uppercase tracking-widest rounded-xl hover:opacity-90 transition-all shadow-sm">
                                <i class="fa-brands fa-fw fa-whatsapp mr-2 text-sm" aria-hidden="true"></i>WhatsApp
                            </a>

                            <!-- Facebook -->
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($buildShareUrl('facebook')) ?>" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center min-h-10 px-4 sm:px-5 py-2.5 bg-blue-600 text-white font-bold text-[10px] uppercase tracking-widest rounded-xl hover:opacity-90 transition-all shadow-sm">
                                <i class="fa-brands fa-fw fa-facebook mr-2 text-sm" aria-hidden="true"></i>Facebook
                            </a>

                            <!-- X -->
                            <a href="https://twitter.com/intent/tweet?text=<?= rawurlencode($post['title']) ?>&url=<?= rawurlencode($buildShareUrl('x')) ?>" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center min-h-10 px-4 sm:px-5 py-2.5 bg-slate-950 text-white font-bold text-[10px] uppercase tracking-widest rounded-xl hover:bg-black transition-all shadow-sm">
                                <i class="fa-brands fa-fw fa-x-twitter mr-2 text-sm" aria-hidden="true"></i>X
                            </a>

                            <!-- Telegram -->
                            <a href="https://t.me/share/url?url=<?= rawurlencode($buildShareUrl('telegram')) ?>&text=<?= rawurlencode($post['title']) ?>" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center min-h-10 px-4 sm:px-5 py-2.5 bg-sky-600 text-white font-bold text-[10px] uppercase tracking-widest rounded-xl hover:opacity-90 transition-all shadow-sm">
                                <i class="fa-brands fa-fw fa-telegram mr-2 text-sm" aria-hidden="true"></i>Telegram
                            </a>

                            <!-- Copy Link -->
                            <button type="button" onclick="copyToClipboard(this)"
                                class="inline-flex items-center min-h-10 px-4 sm:px-5 py-2.5 bg-slate-100 text-slate-700 font-bold text-[10px] uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-all border border-slate-200 shadow-sm">
                                <i class="fa-solid fa-fw fa-link mr-2" aria-hidden="true"></i>Salin Tautan
                            </button>
                        </div>
                    </div>

                    <!-- Tags -->
                    <?php if (!empty($tags)) : ?>
                        <div class="mt-12 pt-10 border-t border-slate-100">
                            <div class="flex items-center flex-wrap gap-3">
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mr-2">Tag Terkait:</span>
                                <?php foreach ($tags as $tag) : ?>
                                    <a href="<?= base_url('tag/' . esc($tag['slug'])) ?>"
                                        class="inline-flex items-center min-h-10 px-4 py-2 bg-slate-50 text-slate-700 text-[11px] font-black uppercase tracking-widest rounded-lg border border-slate-200 hover:bg-blue-800 hover:text-white hover:border-blue-900 transition-all">
                                        <?= esc($tag['name']) ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </article>

            <!-- Berita Terkait -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-5 sm:p-8 md:p-12">
                <h2 class="text-lg font-black text-slate-900 uppercase tracking-widest mb-10 flex items-center">
                    <span class="w-2 h-6 bg-blue-800 mr-4 rounded-full"></span>Berita Terkait
                </h2>
                <?php if (!empty($related_posts)) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php foreach ($related_posts as $related) : ?>
                            <?php
                            $relThumbPath = $related['thumbnail'] ?? '';
                            $relThumbSrc = getOptimizedImageUrl($relThumbPath, 400);
                            ?>
                            <a href="<?= base_url('post/' . esc($related['slug'])) ?>" class="group block relative rounded-2xl overflow-hidden aspect-video border border-slate-200 shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 bg-slate-800">
                                <?php if (!empty($relThumbSrc)) : ?>
                                    <img loading="lazy" decoding="async" src="<?= $relThumbSrc ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="<?= esc($related['title']) ?>" width="400" height="225">
                                <?php else : ?>
                                    <div class="w-full h-full flex items-center justify-center text-slate-600">
                                        <i class="fa-solid fa-fw fa-image text-3xl" aria-hidden="true"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/40 to-transparent p-6 flex flex-col justify-end">
                                    <h3 class="text-white font-bold leading-tight group-hover:text-sky-300 transition-colors tracking-tight"><?= esc($related['title']) ?></h3>
                                    <div class="mt-3 text-[10px] font-bold text-slate-300 uppercase tracking-widest flex items-center">
                                        <i class="fa-regular fa-fw fa-calendar-days mr-2 text-sky-400" aria-hidden="true"></i>
                                        <?= format_date($related['published_at'] ?? $related['created_at'] ?? 'now', 'date_only') ?>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <p class="text-slate-600 text-sm italic text-center py-4">Belum ada berita terkait untuk topik ini.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <aside class="lg:col-span-4 space-y-8 lg:space-y-12 lg:sticky lg:top-28 h-fit">
            <!-- Berita Terbaru Widget -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 sm:p-8 border-b border-slate-100 bg-slate-50/50">
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.2em] flex items-center">
                        <i class="fa-solid fa-fw fa-clock-rotate-left mr-3 text-blue-800" aria-hidden="true"></i>Berita Terbaru
                    </h2>
                </div>
                <div class="p-5 sm:p-8 space-y-6 sm:space-y-8">
                    <?php if (!empty($recent_posts)) : ?>
                        <?php foreach ($recent_posts as $recent) : ?>
                            <?php
                            $recThumbPath = $recent['thumbnail'] ?? '';
                            $recThumbSrc = getOptimizedImageUrl($recThumbPath, 256);
                            ?>
                            <a href="<?= base_url('post/' . esc($recent['slug'])) ?>" class="group flex gap-3.5 sm:gap-5">
                                <div class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden shadow-md border border-slate-100">
                                    <?php if (!empty($recThumbSrc)) : ?>
                                        <img loading="lazy" decoding="async" src="<?= $recThumbSrc ?>" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500" alt="<?= esc($recent['title']) ?>" width="80" height="80">
                                    <?php else: ?>
                                        <div class="w-full h-full bg-slate-50 flex items-center justify-center">
                                            <i class="fa-solid fa-fw fa-image text-slate-200" aria-hidden="true"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 line-clamp-2 group-hover:text-blue-800 transition-colors leading-snug tracking-tight">
                                        <?= esc($recent['title']) ?>
                                    </h3>
                                    <div class="mt-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                        <?= format_date($recent['published_at'] ?? $recent['created_at'] ?? 'now', 'date_only') ?>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="text-slate-600 text-sm italic text-center py-4">Belum ada berita terbaru.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Berita Terpopuler Widget -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 sm:p-8 border-b border-slate-100 bg-slate-50/50">
                    <h2 class="text-xs font-black text-slate-900 uppercase tracking-[0.2em] flex items-center">
                        <i class="fa-solid fa-fw fa-fire mr-3 text-orange-700" aria-hidden="true"></i>Berita Populer
                    </h2>
                </div>
                <div class="p-5 sm:p-8 space-y-6 sm:space-y-8">
                    <?php if (!empty($popular_posts)) : ?>
                        <?php foreach ($popular_posts as $popular) : ?>
                            <?php
                            $popThumbPath = $popular['thumbnail'] ?? '';
                            $popThumbSrc = getOptimizedImageUrl($popThumbPath, 256);
                            ?>
                            <a href="<?= base_url('post/' . esc($popular['slug'])) ?>" class="group flex gap-3.5 sm:gap-5">
                                <div class="flex-shrink-0 w-20 h-20 rounded-xl overflow-hidden shadow-md border border-slate-100">
                                    <?php if (!empty($popThumbSrc)) : ?>
                                        <img loading="lazy" decoding="async" src="<?= $popThumbSrc ?>" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500" alt="<?= esc($popular['title']) ?>" width="80" height="80">
                                    <?php else: ?>
                                        <div class="w-full h-full bg-slate-50 flex items-center justify-center">
                                            <i class="fa-solid fa-fw fa-image text-slate-200" aria-hidden="true"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 line-clamp-2 group-hover:text-blue-800 transition-colors leading-snug tracking-tight">
                                        <?= esc($popular['title']) ?>
                                    </h3>
                                    <div class="mt-2 text-[10px] font-bold text-slate-500 uppercase tracking-widest flex items-center justify-between">
                                        <span><?= format_date($popular['published_at'] ?? 'now', 'date_only') ?></span>
                                        <span class="flex items-center text-orange-700"><i class="fa-regular fa-fw fa-eye mr-1" aria-hidden="true"></i><?= number_format($popular['views'], 0, ',', '.') ?></span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="text-slate-600 text-sm italic text-center py-4">Belum ada data berita populer.</p>
                    <?php endif; ?>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
    function copyToClipboard(btn) {
        const originalHTML = btn.innerHTML;
        const showFeedback = (html, addClass, removeClass) => {
            btn.innerHTML = html;
            btn.classList.replace(removeClass, addClass);
            btn.classList.add('text-white');
            btn.classList.remove('text-slate-700', 'border-slate-200');

            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.replace(addClass, removeClass);
                btn.classList.remove('text-white');
                btn.classList.add('text-slate-700', 'border-slate-200');
            }, 3000);
        };

        navigator.clipboard.writeText(window.location.href)
            .then(() => showFeedback('<i class="fa-solid fa-fw fa-check mr-2" aria-hidden="true"></i>Tautan Disalin', 'bg-emerald-600', 'bg-slate-100'))
            .catch(() => showFeedback('<i class="fa-solid fa-fw fa-triangle-exclamation mr-2" aria-hidden="true"></i>Gagal Menyalin', 'bg-red-600', 'bg-slate-100'));
    }
</script>

<?= $this->endSection() ?>