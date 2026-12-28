<!-- Navbar -->
<nav class="bg-blue-900 text-white shadow-xl sticky top-0 z-50 border-b border-blue-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <a href="<?= base_url('/') ?>" class="flex-shrink-0 flex items-center">
                    <img src="<?= getOptimizedImageUrl(get_setting('site_logo', 'humas.png'), 320) ?>" alt="<?= esc(get_setting('site_name', 'Humas Sinjai')) ?>" width="200" height="40" class="h-10 w-auto" fetchpriority="high" decoding="async">
                </a>
                <div class="hidden xl:ml-10 xl:flex xl:space-x-2">
                    <a href="<?= base_url('/') ?>" class="px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider <?= url_is('/') ? 'bg-blue-800 shadow-inner' : 'hover:bg-blue-800 transition-colors' ?>">
                        Beranda
                    </a>

                    <a href="<?= base_url('posts') ?>" class="px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider <?= (url_is('posts*') || url_is('post/*')) ? 'bg-blue-800 shadow-inner' : 'hover:bg-blue-800 transition-colors' ?>">
                        Berita
                    </a>
                    <a href="<?= base_url('program-prioritas') ?>" class="px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider <?= url_is('program-prioritas') ? 'bg-blue-800 shadow-inner' : 'hover:bg-blue-800 transition-colors' ?>">
                        Program
                    </a>

                    <!-- Dropdown Kategori -->
                    <div class="relative group" data-dropdown>
                        <button type="button" data-dropdown-toggle aria-haspopup="true" aria-expanded="false" aria-controls="nav-categories-menu" class="px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider inline-flex items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 <?= (url_is('categories*') || url_is('category/*')) ? 'bg-blue-800 shadow-inner' : 'hover:bg-blue-800 transition-all' ?>">
                            Kategori
                            <i class="fa-solid fa-fw fa-chevron-down ml-2 text-[10px] opacity-50" aria-hidden="true"></i>
                        </button>
                        <div id="nav-categories-menu" data-dropdown-panel class="absolute left-0 mt-0 w-[26rem] max-w-[calc(100vw-4rem)] rounded-xl shadow-2xl bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:translate-y-1 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-1 transition-all duration-200 z-50">
                            <div class="p-3">
                                <?php if (!empty($categories)): ?>
                                    <div class="grid grid-cols-2 gap-x-2 gap-y-1">
                                        <?php foreach ($categories as $category) : ?>
                                            <a href="<?= base_url('category/' . esc($category['slug'])) ?>" class="block px-3 py-2 rounded-lg text-xs font-bold leading-snug transition-colors <?= url_is('category/' . $category['slug']) ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-800' ?>">
                                                <?= esc($category['name']) ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="border-t border-slate-100 mt-3 pt-2">
                                    <a href="<?= base_url('categories') ?>" class="block px-3 py-2.5 rounded-lg text-xs font-black text-blue-800 hover:bg-blue-50 uppercase tracking-widest">
                                        Lihat Semua Kategori
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Profil -->
                    <div class="relative group" data-dropdown>
                        <button type="button" data-dropdown-toggle aria-haspopup="true" aria-expanded="false" aria-controls="nav-profile-menu" class="px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider inline-flex items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 <?= url_is('profil/*') ? 'bg-blue-800 shadow-inner' : 'hover:bg-blue-800 transition-all' ?>">
                            Profil
                            <i class="fa-solid fa-fw fa-chevron-down ml-2 text-[10px] opacity-50" aria-hidden="true"></i>
                        </button>
                        <div id="nav-profile-menu" data-dropdown-panel class="absolute left-0 mt-0 w-56 rounded-xl shadow-2xl bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:translate-y-1 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-1 transition-all duration-200 z-50">
                            <div class="p-2 space-y-1">
                                <?php
                                $profileNavItems = [
                                    'profil/bupati' => 'Bupati Sinjai',
                                    'profil/wakil-bupati' => 'Wakil Bupati',
                                    'profil/sekda' => 'Sekretaris Daerah',
                                ];
                                foreach ($profileNavItems as $path => $label) : ?>
                                    <a href="<?= base_url($path) ?>" class="block px-3 py-2.5 rounded-lg text-xs font-black uppercase tracking-widest transition-colors <?= url_is($path) ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-900' ?>"><?= $label ?></a>
                                <?php endforeach; ?>
                                <div class="border-t border-slate-100 my-1"></div>
                                <a href="<?= base_url('profil/pejabat-daerah') ?>" class="block px-3 py-2.5 rounded-lg text-xs font-black uppercase tracking-widest transition-colors <?= url_is('profil/pejabat-daerah') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-900' ?>">Pejabat Daerah</a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Live -->
                    <div class="relative group" data-dropdown>
                        <button type="button" data-dropdown-toggle aria-haspopup="true" aria-expanded="false" aria-controls="nav-live-menu" class="px-3 py-2 rounded-lg text-sm font-bold uppercase tracking-wider inline-flex items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 <?= url_is('live/*') ? 'bg-blue-800 shadow-inner' : 'hover:bg-blue-800 transition-all' ?>">
                            <span class="relative flex h-2 w-2 mr-2" aria-hidden="true">
                                <span class="motion-safe:animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                            </span>
                            Live
                            <i class="fa-solid fa-fw fa-chevron-down ml-2 text-[10px] opacity-50" aria-hidden="true"></i>
                        </button>
                        <div id="nav-live-menu" data-dropdown-panel class="absolute left-0 mt-0 w-56 rounded-xl shadow-2xl bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-hover:translate-y-1 group-focus-within:opacity-100 group-focus-within:visible group-focus-within:translate-y-1 transition-all duration-200 z-50">
                            <div class="p-2 space-y-1">
                                <a href="<?= base_url('live/radio') ?>" class="block px-3 py-2.5 rounded-lg text-xs font-black uppercase tracking-widest transition-colors <?= url_is('live/radio') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-900' ?>">Suara Bersatu FM</a>
                                <a href="<?= base_url('live/tv') ?>" class="block px-3 py-2.5 rounded-lg text-xs font-black uppercase tracking-widest transition-colors <?= url_is('live/tv') ? 'bg-blue-50 text-blue-900' : 'text-slate-700 hover:bg-blue-50 hover:text-blue-900' ?>">Sinjai TV</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden xl:flex items-center">
                <form action="<?= base_url('search') ?>" method="get" class="relative">
                    <input type="text" name="q" placeholder="Contoh: pembangunan, kesehatan" required aria-label="Cari berita"
                        class="bg-blue-950 text-white placeholder-blue-300 text-xs font-bold uppercase tracking-wider rounded-xl border-none focus:ring-2 focus:ring-sky-500 pl-5 pr-12 py-3 w-72 shadow-inner transition-all">
                    <button type="submit" aria-label="Cari berita" class="absolute right-0 top-0 h-full px-4 text-blue-200 hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 rounded-r-xl">
                        <i class="fa-solid fa-fw fa-search" aria-hidden="true"></i>
                    </button>
                </form>
            </div>

            <!-- Mobile menu button -->
            <div class="xl:hidden flex items-center">
                <button type="button" id="mobile-menu-button" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="mobile-menu" class="inline-flex items-center justify-center p-3 rounded-xl text-white hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 transition-colors border border-blue-700/50">
                    <i class="fa-solid fa-fw fa-bars text-xl" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden xl:hidden bg-blue-950 px-4 pt-4 pb-8 space-y-2 border-t border-blue-800 max-h-[calc(100vh-5rem)] overflow-y-auto">
        <a href="<?= base_url('/') ?>" class="block px-4 py-3 rounded-xl text-sm font-black uppercase tracking-widest <?= url_is('/') ? 'bg-blue-800 text-white shadow-lg' : 'text-blue-200 hover:bg-blue-900 hover:text-white' ?>">Beranda</a>

        <a href="<?= base_url('posts') ?>" class="block px-4 py-3 rounded-xl text-sm font-black uppercase tracking-widest <?= (url_is('posts*') || url_is('post/*')) ? 'bg-blue-800 text-white shadow-lg' : 'text-blue-200 hover:bg-blue-900 hover:text-white' ?>">Berita</a>

        <a href="<?= base_url('program-prioritas') ?>" class="block px-4 py-3 rounded-xl text-sm font-black uppercase tracking-widest <?= url_is('program-prioritas') ? 'bg-blue-800 text-white shadow-lg' : 'text-blue-200 hover:bg-blue-900 hover:text-white' ?>">Program</a>

        <!-- Mobile Kategori Collapsible -->
        <div class="py-2">
            <button type="button" id="mobile-categories-button" aria-haspopup="true" aria-expanded="false" aria-controls="mobile-categories-menu" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-black uppercase tracking-widest transition-all <?= (url_is('categories*') || url_is('category/*')) ? 'bg-blue-800 text-white shadow-lg' : 'text-blue-200 hover:bg-blue-900 hover:text-white' ?>">
                <span>Kategori</span>
                <i class="fa-solid fa-fw fa-chevron-down text-[10px] transition-transform duration-300" id="mobile-categories-arrow" aria-hidden="true"></i>
            </button>
            <div id="mobile-categories-menu" class="hidden pl-4 pr-2 mt-2 space-y-1 border-l-2 border-blue-800 ml-4">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category) : ?>
                        <a href="<?= base_url('category/' . esc($category['slug'])) ?>" class="px-2 py-2.5 min-h-10 flex items-center rounded-lg text-xs font-bold transition-colors <?= url_is('category/' . $category['slug']) ? 'bg-blue-800 text-white' : 'text-blue-100 hover:text-white' ?>">
                            <?= esc($category['name']) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
                <a href="<?= base_url('categories') ?>" class="flex items-center min-h-10 px-2 py-2.5 text-[10px] font-black text-sky-400 uppercase tracking-widest border-t border-blue-900/50 mt-2">Lihat Semua Kategori</a>
            </div>
        </div>

        <!-- Mobile Profil Collapsible -->
        <div class="py-2">
            <button type="button" id="mobile-profile-button" aria-haspopup="true" aria-expanded="false" aria-controls="mobile-profile-menu" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-black uppercase tracking-widest transition-all <?= url_is('profil/*') ? 'bg-blue-800 text-white shadow-lg' : 'text-blue-200 hover:bg-blue-900 hover:text-white' ?>">
                <span>Profil</span>
                <i class="fa-solid fa-fw fa-chevron-down text-[10px] transition-transform duration-300" id="mobile-profile-arrow" aria-hidden="true"></i>
            </button>
            <div id="mobile-profile-menu" class="hidden pl-4 pr-2 mt-2 space-y-1 border-l-2 border-blue-800 ml-4">
                <a href="<?= base_url('profil/bupati') ?>" class="flex items-center min-h-10 px-2 py-2.5 rounded-lg text-xs font-bold transition-colors <?= url_is('profil/bupati') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:text-white' ?>">Bupati Sinjai</a>
                <a href="<?= base_url('profil/wakil-bupati') ?>" class="flex items-center min-h-10 px-2 py-2.5 rounded-lg text-xs font-bold transition-colors <?= url_is('profil/wakil-bupati') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:text-white' ?>">Wakil Bupati</a>
                <a href="<?= base_url('profil/sekda') ?>" class="flex items-center min-h-10 px-2 py-2.5 rounded-lg text-xs font-bold transition-colors <?= url_is('profil/sekda') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:text-white' ?>">Sekretaris Daerah</a>
                <div class="border-t border-blue-900/50 my-2"></div>
                <a href="<?= base_url('profil/pejabat-daerah') ?>" class="flex items-center min-h-10 px-2 py-2.5 rounded-lg text-xs font-bold transition-colors <?= url_is('profil/pejabat-daerah') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:text-white' ?>">Pejabat Daerah</a>
            </div>
        </div>

        <!-- Mobile Live Collapsible -->
        <div class="py-2">
            <button type="button" id="mobile-live-button" aria-haspopup="true" aria-expanded="false" aria-controls="mobile-live-menu" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-black uppercase tracking-widest transition-all <?= url_is('live/*') ? 'bg-blue-800 text-white shadow-lg' : 'text-blue-200 hover:bg-blue-900 hover:text-white' ?>">
                <span class="flex items-center">
                    <span class="relative flex h-2 w-2 mr-2" aria-hidden="true">
                        <span class="motion-safe:animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                    </span>
                    Live
                </span>
                <i class="fa-solid fa-fw fa-chevron-down text-[10px] transition-transform duration-300" id="mobile-live-arrow" aria-hidden="true"></i>
            </button>
            <div id="mobile-live-menu" class="hidden pl-4 pr-2 mt-2 space-y-1 border-l-2 border-blue-800 ml-4">
                <a href="<?= base_url('live/radio') ?>" class="flex items-center min-h-10 px-2 py-2.5 rounded-lg text-xs font-bold transition-colors <?= url_is('live/radio') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:text-white' ?>">Suara Bersatu FM</a>
                <a href="<?= base_url('live/tv') ?>" class="flex items-center min-h-10 px-2 py-2.5 rounded-lg text-xs font-bold transition-colors <?= url_is('live/tv') ? 'bg-blue-800 text-white' : 'text-blue-100 hover:text-white' ?>">Sinjai TV</a>
            </div>
        </div>

        <div class="pt-6">
            <form action="<?= base_url('search') ?>" method="get" class="relative">
                <input type="text" name="q" placeholder="Contoh: pembangunan, kesehatan" required aria-label="Cari berita"
                    class="bg-blue-900 text-white placeholder-blue-300 text-xs font-bold uppercase tracking-wider rounded-xl border-none focus:ring-2 focus:ring-sky-500 pl-5 pr-12 py-4 w-full shadow-inner transition-all">
                <button type="submit" aria-label="Cari berita" class="absolute right-0 top-0 h-full px-4 text-blue-200 hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 rounded-r-xl">
                    <i class="fa-solid fa-fw fa-search" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </div>
</nav>