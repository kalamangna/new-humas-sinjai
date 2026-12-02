<?php
/**
 * Komponen header judul halaman publik (murni tampilan).
 *
 * @var string $title
 * @var string|null $subtitle
 * @var string|null $subtitleHtml
 * @var string $marginBottom
 */
$subtitle = $subtitle ?? null;
$subtitleHtml = $subtitleHtml ?? null;
$marginBottom = $marginBottom ?? 'mb-12';
?>
<div class="flex flex-col md:flex-row md:items-end justify-between <?= esc($marginBottom) ?> gap-6 border-b border-slate-200 pb-6">
    <div>
        <h1 class="text-3xl md:text-5xl font-black text-slate-900 tracking-tight uppercase flex items-center">
            <?= esc($title) ?>
        </h1>
        <?php if (!empty($subtitleHtml)) : ?>
            <p class="mt-2 text-slate-500 font-medium"><?= $subtitleHtml ?></p>
        <?php elseif (!empty($subtitle)) : ?>
            <p class="mt-2 text-slate-500 font-medium"><?= esc($subtitle) ?></p>
        <?php endif; ?>
    </div>
    <div class="hidden md:block w-24 h-1.5 bg-blue-900 rounded-full shadow-lg shadow-blue-900/20"></div>
</div>
