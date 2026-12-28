<?php
/**
 * Komponen daftar tautan media sosial (murni tampilan).
 *
 * @var array<string, string|null> $links
 * @var string $variant 'dark'|'light'
 * @var string $containerClass
 */
$variant = $variant ?? 'light';
$containerClass = $containerClass ?? 'flex flex-wrap gap-3';

$platforms = [
    'facebook'  => ['icon' => 'fa-facebook-f', 'label' => 'Kunjungi Facebook Kami'],
    'instagram' => ['icon' => 'fa-instagram', 'label' => 'Kunjungi Instagram Kami'],
    'youtube'   => ['icon' => 'fa-youtube', 'label' => 'Kunjungi Kanal YouTube Kami'],
    'tiktok'    => ['icon' => 'fa-tiktok', 'label' => 'Kunjungi TikTok Kami'],
    'twitter'   => ['icon' => 'fa-x-twitter', 'label' => 'Kunjungi X Kami'],
];

$itemClass = $variant === 'dark'
    ? 'w-10 h-10 rounded-xl bg-slate-900 hover:bg-blue-900 inline-flex items-center justify-center hover:text-sky-400 transition-all'
    : 'w-10 h-10 bg-white border border-slate-200 text-slate-500 rounded-xl inline-flex items-center justify-center hover:bg-blue-800 hover:text-white hover:border-blue-800 transition-all shadow-sm';

$iconSizeClass = $variant === 'dark' ? 'text-lg' : 'text-sm';
?>
<div class="<?= esc($containerClass) ?>">
    <?php foreach ($platforms as $key => $meta) :
        $url = $links[$key] ?? null;
        if (empty($url)) {
            continue;
        }
    ?>
        <a href="<?= esc($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc($meta['label']) ?>" class="<?= $itemClass ?>">
            <i class="fa-brands fa-fw <?= $meta['icon'] ?> <?= $iconSizeClass ?>" aria-hidden="true"></i>
        </a>
    <?php endforeach; ?>
</div>
