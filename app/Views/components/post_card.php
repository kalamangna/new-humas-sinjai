<article class="group bg-white rounded-3xl shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 overflow-hidden flex flex-col border border-slate-200 h-full">
    <!-- Image Container -->
    <div class="relative w-full aspect-video overflow-hidden bg-slate-100">
        <a href="<?= base_url('post/' . esc($post['slug'] ?? '')) ?>" class="block h-full">
            <?php 
                $thumbPath = $post['thumbnail'] ?? '';
                $thumbSrc = getOptimizedImageUrl($thumbPath, 640);
            ?>
            <?php if (!empty($thumbSrc)) : ?>
                <img loading="lazy" decoding="async" src="<?= $thumbSrc ?>" alt="<?= esc($post['title']) ?>" width="640" height="360"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fa-solid fa-fw fa-image text-slate-300 text-6xl"></i>
                </div>
            <?php endif; ?>
        </a>

    </div>

    <!-- Content -->
    <div class="p-5 sm:p-8 lg:p-10 flex flex-col flex-1">
        <h2 class="text-xl font-bold text-slate-900 mb-5 line-clamp-2 leading-tight group-hover:text-blue-900 transition-colors tracking-tight">
            <a href="<?= base_url('post/' . esc($post['slug'] ?? '')) ?>">
                <?= esc($post['title']) ?>
            </a>
        </h2>
        
        <p class="text-slate-600 text-sm mb-6 line-clamp-3 leading-relaxed font-medium">
            <?= word_limiter(strip_tags($post['content']), 22) ?>
        </p>

        <!-- Categories (Moved Below Content) -->
        <?php if (!empty($post['categories'])) : ?>
            <div class="flex flex-wrap gap-2 mb-6">
                <?php foreach ($post['categories'] as $category) : ?>
                    <a href="<?= base_url('category/' . esc($category['slug'])) ?>" 
                        class="inline-flex items-center px-3 py-1.5 bg-blue-50 text-blue-900 text-[11px] font-black uppercase tracking-widest rounded-lg hover:bg-blue-100 transition-colors border border-blue-100">
                        <?= esc($category['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="mt-auto pt-6 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-600 font-black uppercase tracking-[0.15em]">
            <span class="flex items-center">
                <i class="fa-regular fa-fw fa-calendar-days mr-2 text-blue-900" aria-hidden="true"></i>
                <?php
                    $dateField = $post['published_at'] ?: ($post['created_at'] ?: date('Y-m-d'));
                    echo format_date($dateField, 'date_only');
                ?>
            </span>
            <span class="flex items-center">
                <i class="fa-regular fa-fw fa-user mr-2 text-blue-900" aria-hidden="true"></i>
                <?= esc($post['author_name'] ?? 'Admin') ?>
            </span>
        </div>
    </div>
</article>