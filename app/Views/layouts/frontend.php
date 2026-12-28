<!DOCTYPE html>
<html lang="id" class="motion-safe:scroll-smooth">

<?= view('layouts/partials/head') ?>

<body class="bg-slate-50 text-slate-900 font-sans antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2 focus:bg-blue-900 focus:text-white focus:rounded-lg focus:font-bold focus:shadow-xl focus:ring-2 focus:ring-sky-400">Lewati ke konten utama</a>

    <?= view('layouts/partials/navbar') ?>

    <!-- Main Content -->
    <main id="main-content" class="min-h-screen">
        <div class="<?= url_is('/') ? '' : 'pb-12 md:pb-20 pt-2 md:pt-4' ?>">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <?= view('layouts/partials/footer') ?>

    <?= view('layouts/partials/scripts') ?>

</body>

</html>