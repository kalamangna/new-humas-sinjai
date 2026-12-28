<?php
/**
 * Komponen navigasi breadcrumb halaman publik (murni tampilan).
 *
 * @var list<array{label: string, url?: string|null}> $items
 */
$items = $items ?? [];
?>
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-y-2 gap-x-1 md:gap-x-3 text-[10px] font-black uppercase tracking-[0.3em]">
        <li class="inline-flex items-center">
            <a href="<?= base_url('/') ?>" class="text-slate-600 hover:text-blue-800 transition-colors">
                <i class="fa-solid fa-fw fa-house mr-2 text-blue-800" aria-hidden="true"></i>Beranda
            </a>
        </li>
        <?php foreach ($items as $item) :
            $label = $item['label'] ?? '';
            $url = $item['url'] ?? null;
        ?>
            <li>
                <div class="flex items-center">
                    <i class="fa-solid fa-fw fa-chevron-right text-slate-400 text-[8px] mx-3" aria-hidden="true"></i>
                    <?php if (!empty($url)) : ?>
                        <a href="<?= $url ?>" class="text-slate-600 hover:text-blue-800 transition-colors"><?= esc($label) ?></a>
                    <?php else : ?>
                        <span aria-current="page" class="text-slate-600 truncate max-w-[150px] md:max-w-none"><?= esc($label) ?></span>
                    <?php endif; ?>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
