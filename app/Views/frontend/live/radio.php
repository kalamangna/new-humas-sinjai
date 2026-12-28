<?= $this->extend('layouts/frontend') ?>

<?= $this->section('schema') ?>
<?= generate_schema_breadcrumb([
    'Suara Bersatu FM' => current_url()
]) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 md:py-8">
    <?= view('components/breadcrumb', ['items' => [['label' => 'Suara Bersatu FM']]]) ?>

    <?= view('components/page_header', ['title' => $title]) ?>

    <!-- Player Section -->
    <div class="max-w-xl mx-auto mb-10">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden p-6 sm:p-8 md:p-12 text-center group hover:shadow-xl transition-all duration-500">
            <!-- Integrated Radio Visual & Play Button -->
            <div class="relative w-52 h-52 sm:w-64 sm:h-64 mx-auto mb-8">
                <button type="button" id="play-btn" aria-label="Putar atau hentikan siaran radio" class="relative w-52 h-52 sm:w-64 sm:h-64 bg-slate-900 rounded-3xl flex flex-col items-center justify-center shadow-2xl ring-4 ring-slate-50 overflow-hidden hover:scale-105 active:scale-95 transition-all duration-500 group/btn">
                    <img src="<?= base_url('sbfm.png') ?>" class="absolute w-36 sm:w-48 h-auto opacity-20 group-hover/btn:scale-110 transition-transform duration-[3s] object-contain" alt="" aria-hidden="true">
                    
                    <div class="relative z-10 flex flex-col items-center space-y-6">
                        <!-- 1. Equalizer (Top) -->
                        <div id="equalizer" class="flex items-end space-x-2 h-12 opacity-20 transition-all duration-500">
                            <div class="w-2 bg-blue-500 rounded-full h-2 bar-1"></div>
                            <div class="w-2 bg-blue-500 rounded-full h-2 bar-2"></div>
                            <div class="w-2 bg-blue-500 rounded-full h-2 bar-3"></div>
                            <div class="w-2 bg-blue-500 rounded-full h-2 bar-4"></div>
                            <div class="w-2 bg-blue-500 rounded-full h-2 bar-5"></div>
                        </div>

                        <!-- 2. Frequency (Middle - Persistent) -->
                        <div class="text-3xl font-black text-white tracking-tighter drop-shadow-md">
                            95,5 <span class="text-xs text-blue-400 uppercase font-bold ml-0.5 tracking-widest">FM</span>
                        </div>

                        <!-- 3. Play Icon & Loading (Bottom) -->
                        <div class="relative">
                            <div id="play-icon-container" class="transition-transform duration-300">
                                <i id="play-icon" class="fa-solid fa-play text-4xl text-white ml-1 drop-shadow-lg"></i>
                            </div>
                            
                            <!-- Loading Spinner (Inside) -->
                            <div id="buffering-indicator" class="hidden absolute inset-0 flex items-center justify-center">
                                <div class="w-10 h-10 border-4 border-white/20 border-t-white rounded-full animate-spin"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute inset-0 bg-blue-600/10 mix-blend-overlay"></div>
                </button>
            </div>

            <!-- Audio Player -->
            <div class="w-full max-w-xs mx-auto">
                <p id="status-msg" aria-live="polite" class="text-xs font-bold uppercase tracking-widest text-slate-600 mb-6">Siap diputar</p>

                <audio id="radio-player" class="hidden">
                    <source src="<?= esc($stream_url) ?>" type="audio/mpeg">
                </audio>

                <div class="space-y-6">
                    <div class="flex items-center space-x-3 bg-slate-50 px-4 sm:px-6 py-3 rounded-2xl border border-slate-100">
                        <button type="button" id="mute-btn" aria-label="Bisukan atau aktifkan suara" class="min-w-10 min-h-10 inline-flex items-center justify-center rounded-lg text-slate-600 hover:text-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-800 transition-colors"><i id="volume-icon" class="fa-solid fa-volume-high text-base" aria-hidden="true"></i></button>
                        <input type="range" id="volume-slider" aria-label="Pengatur volume radio" min="0" max="1" step="0.01" value="1" class="flex-1 accent-blue-800 h-2 rounded-full cursor-pointer touch-pan-x py-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-800">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes equalizer { 0%, 100% { height: 15%; } 50% { height: 100%; } }
    @media (prefers-reduced-motion: no-preference) {
        .playing .bar-1 { animation: equalizer 0.8s ease-in-out infinite; }
        .playing .bar-2 { animation: equalizer 1.2s ease-in-out infinite 0.1s; }
        .playing .bar-3 { animation: equalizer 0.9s ease-in-out infinite 0.2s; }
        .playing .bar-4 { animation: equalizer 1.1s ease-in-out infinite 0.3s; }
        .playing .bar-5 { animation: equalizer 1.0s ease-in-out infinite 0.4s; }
    }
</style>


<script>
    const audio = document.getElementById('radio-player');
    const playBtn = document.getElementById('play-btn');
    const playIcon = document.getElementById('play-icon');
    const volumeSlider = document.getElementById('volume-slider');
    const volumeIcon = document.getElementById('volume-icon');
    const muteBtn = document.getElementById('mute-btn');
    const statusMsg = document.getElementById('status-msg');
    const bufferingIndicator = document.getElementById('buffering-indicator');
    const equalizer = document.getElementById('equalizer');

    let lastVolume = 1;

    playBtn.addEventListener('click', () => {
        if (audio.paused) {
            if (statusMsg) statusMsg.innerText = 'Menyambungkan...';
            showLoading(true);
            audio.load();
            audio.play().then(() => updateUI(true)).catch(() => {
                if (statusMsg) {
                    statusMsg.innerText = 'Siaran gagal dimuat. Tekan putar untuk mencoba lagi.';
                    statusMsg.classList.add('text-red-600');
                }
                showLoading(false);
            });
        } else {
            audio.pause();
            updateUI(false);
            if (statusMsg) statusMsg.innerText = 'Dijeda';
        }
    });

    function showLoading(isLoading) {
        if (isLoading) {
            bufferingIndicator.classList.remove('hidden');
            playIcon.classList.add('opacity-0');
        } else {
            bufferingIndicator.classList.add('hidden');
            playIcon.classList.remove('opacity-0');
        }
    }

    function updateUI(isPlaying) {
        const iconContainer = document.getElementById('play-icon-container');

        if (isPlaying) {
            playIcon.classList.replace('fa-play', 'fa-pause');
            playIcon.classList.remove('ml-1');
            if (statusMsg) {
                statusMsg.innerText = 'Sedang diputar';
                statusMsg.classList.replace('text-slate-600', 'text-red-600');
            }
            showLoading(false);

            equalizer.classList.add('playing');
            equalizer.classList.remove('opacity-20', 'opacity-50');
            equalizer.classList.add('opacity-100');
            if (iconContainer) iconContainer.classList.add('scale-110');
        } else {
            playIcon.classList.replace('fa-pause', 'fa-play');
            playIcon.classList.add('ml-1');
            showLoading(false);
            if (statusMsg) {
                statusMsg.innerText = 'Dijeda';
                statusMsg.classList.replace('text-red-600', 'text-slate-600');
            }

            equalizer.classList.remove('playing');
            equalizer.classList.remove('opacity-100');
            equalizer.classList.add('opacity-20');
            if (iconContainer) iconContainer.classList.remove('scale-110');
        }
    }

    volumeSlider.addEventListener('input', (e) => {
        audio.volume = e.target.value;
        updateVolumeIcon(e.target.value);
    });

    muteBtn.addEventListener('click', () => {
        if (audio.volume > 0) { lastVolume = audio.volume; audio.volume = 0; volumeSlider.value = 0; }
        else { audio.volume = lastVolume; volumeSlider.value = lastVolume; }
        updateVolumeIcon(audio.volume);
    });

    function updateVolumeIcon(volume) {
        volumeIcon.className = 'fa-solid text-lg ' + (volume == 0 ? 'fa-volume-xmark' : (volume < 0.5 ? 'fa-volume-low' : 'fa-volume-high'));
    }

    audio.addEventListener('waiting', () => showLoading(true));
    audio.addEventListener('playing', () => showLoading(false));
    audio.addEventListener('error', () => { 
        if (statusMsg) {
            statusMsg.innerText = 'Siaran sedang tidak tersedia. Coba beberapa saat lagi.'; 
            statusMsg.classList.add('text-red-600'); 
        }
        updateUI(false); 
    });
</script>

<?= $this->endSection() ?>