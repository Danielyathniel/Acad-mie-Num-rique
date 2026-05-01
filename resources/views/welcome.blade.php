@extends('layouts.app')

@section('content')
{{-- ==================== HERO SLIDER PLEINE LARGEUR ==================== --}}
<div class="w-full mb-16 overflow-hidden shadow-lg">
    <div class="swiper heroSwiper w-full">
        <div class="swiper-wrapper">
            
            {{-- SLIDE 1 --}}
            <div class="swiper-slide">
                <div class="relative h-[550px] md:h-[650px] flex items-center justify-center text-center bg-cover bg-center bg-no-repeat" 
                     style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(11,43,68,0.85)), url('{{ asset('images/slider/image1.jpeg') }}');">
                    <div class="px-4 animate__animated animate__fadeInUp">
                        <div class="inline-block px-3 py-1 bg-amber-500/20 backdrop-blur-sm rounded-full text-amber-300 text-sm mb-4 animate__animated animate__pulse animate__infinite">✨ L'ÉDUCATION PROPULSÉE PAR L'IA 2.0</div>
                        <h2 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 drop-shadow-lg animate__animated animate__fadeInUp animate__delay-1s">L'AVENIR DE<br>L'EXCELLENCE.</h2>
                        <p class="text-xl md:text-2xl text-white/90 mb-8 max-w-2xl mx-auto animate__animated animate__fadeInUp animate__delay-2s">Rejoignez l'élite mondiale. Une plateforme chirurgicale conçue pour les esprits visionnaires.</p>
                        <a href="{{ route('register') }}" class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-10 py-4 rounded-xl text-lg font-semibold transition transform hover:scale-105 hover:shadow-xl animate__animated animate__fadeInUp animate__delay-3s">Commencer gratuitement</a>
                    </div>
                </div>
            </div>

            {{-- SLIDE 2 --}}
            <div class="swiper-slide">
                <div class="relative h-[550px] md:h-[650px] flex items-center justify-center text-center bg-cover bg-center bg-no-repeat" 
                     style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(11,43,68,0.85)), url('{{ asset('images/slider/image2.jpeg') }}');">
                    <div class="px-4 animate__animated animate__fadeInUp">
                        <h2 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 drop-shadow-lg animate__animated animate__fadeInUp animate__delay-1s">Des experts à votre écoute</h2>
                        <p class="text-2xl md:text-3xl text-white/95 mb-10 max-w-3xl mx-auto drop-shadow-md animate__animated animate__fadeInUp animate__delay-2s">Formez-vous avec les meilleurs professeurs et mentors</p>
                        <a href="#programmes" class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-10 py-4 rounded-xl text-lg font-semibold transition transform hover:scale-105 hover:shadow-xl animate__animated animate__fadeInUp animate__delay-3s">Explorer les cours</a>
                    </div>
                </div>
            </div>

            {{-- SLIDE 3 --}}
            <div class="swiper-slide">
                <div class="relative h-[550px] md:h-[650px] flex items-center justify-center text-center bg-cover bg-center bg-no-repeat" 
                     style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(11,43,68,0.85)), url('{{ asset('images/slider/image3.jpeg') }}');">
                    <div class="px-4 animate__animated animate__fadeInUp">
                        <h2 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 drop-shadow-lg animate__animated animate__fadeInUp animate__delay-1s">Obtenez vos certificats</h2>
                        <p class="text-2xl md:text-3xl text-white/95 mb-10 max-w-3xl mx-auto drop-shadow-md animate__animated animate__fadeInUp animate__delay-2s">Validez vos compétences et boostez votre carrière</p>
                        <a href="#certificats-section" class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-10 py-4 rounded-xl text-lg font-semibold transition transform hover:scale-105 hover:shadow-xl animate__animated animate__fadeInUp animate__delay-3s">Voir les certificats</a>
                    </div>
                </div>
            </div>

            {{-- SLIDE 4 --}}
            <div class="swiper-slide">
                <div class="relative h-[550px] md:h-[650px] flex items-center justify-center text-center bg-cover bg-center bg-no-repeat" 
                     style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(11,43,68,0.85)), url('{{ asset('images/slider/image4.jpeg') }}');">
                    <div class="px-4 animate__animated animate__fadeInUp">
                        <h2 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 drop-shadow-lg animate__animated animate__fadeInUp animate__delay-1s">100% en ligne, 100% flexible</h2>
                        <p class="text-2xl md:text-3xl text-white/95 mb-10 max-w-3xl mx-auto drop-shadow-md animate__animated animate__fadeInUp animate__delay-2s">Apprenez à votre rythme, où que vous soyez</p>
                        <a href="#programmes" class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-10 py-4 rounded-xl text-lg font-semibold transition transform hover:scale-105 hover:shadow-xl animate__animated animate__fadeInUp animate__delay-3s">Commencer gratuitement</a>
                    </div>
                </div>
            </div>

        </div>
        <div class="swiper-pagination hero-pagination"></div>
        <div class="swiper-button-next hero-next !text-white !bg-black/30 !rounded-full !w-12 !h-12 !hidden md:!flex"></div>
        <div class="swiper-button-prev hero-prev !text-white !bg-black/30 !rounded-full !w-12 !h-12 !hidden md:!flex"></div>
    </div>
</div>

{{-- ==================== SECTION NOS PROGRAMMES ==================== --}}
<div id="programmes" class="w-full px-4 sm:px-6 lg:px-8 scroll-mt-24" data-aos="fade-up" data-aos-duration="1000">
    <div class="text-center mb-12">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 animate__animated animate__fadeIn">📖 Nos programmes</h2>
        <p class="text-xl text-white/80 max-w-2xl mx-auto animate__animated animate__fadeInUp">Découvrez nos formations complètes par matière et commencez votre apprentissage dès aujourd'hui</p>
        <div class="w-24 h-1 bg-amber-500 mx-auto mt-4 rounded-full animate__animated animate__zoomIn"></div>
    </div>
</div>

{{-- ==================== 4 CARROUSSELS ==================== --}}
<div class="w-full px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mt-8">
        @php
            $carrousels = [
                ['name' => 'carrousel1', 'title' => '🔬 Sciences & Langues', 'items' => [['PCT', 'slate', 'Physique, Chimie, Tech', 'pct'], ['Anglais', 'slate', 'Langue étrangère', 'anglais']]],
                ['name' => 'carrousel2', 'title' => '📚 Lettres & Sciences', 'items' => [['Français', 'slate', 'Littérature', 'francais'], ['Mathématiques', 'slate', 'Algèbre & géométrie', 'mathematiques']]],
                ['name' => 'carrousel3', 'title' => '🌍 Langues étrangères', 'items' => [['Allemand', 'slate', 'Culture germanique', 'allemand'], ['Espagnol', 'slate', 'Culture hispanique', 'espagnol']]],
                ['name' => 'carrousel4', 'title' => '🧬 Sciences sociales', 'items' => [['SVT', 'slate', 'Sciences de la vie', 'svt'], ['SES', 'slate', 'Sciences éco & sociales', 'ses']]]
            ];
            $colors = [
                'slate' => 'from-slate-700 to-slate-900',
                'green' => 'from-green-400 to-green-600', 
                'blue' => 'from-blue-400 to-blue-600', 
                'red' => 'from-red-400 to-red-600', 
                'purple' => 'from-purple-400 to-purple-600', 
                'yellow' => 'from-yellow-400 to-yellow-600', 
                'emerald' => 'from-emerald-400 to-emerald-600', 
                'cyan' => 'from-cyan-400 to-cyan-600'
            ];
        @endphp
        @foreach($carrousels as $index => $carrousel)
        <div class="bg-white rounded-2xl p-5 shadow-lg card-hover hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="{{ 100 + $index * 100 }}" data-aos-duration="800">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl font-bold text-gray-800">{{ $carrousel['title'] }}</h3>
                <div class="flex gap-2">
                    <button class="{{ $carrousel['name'] }}-prev bg-gray-200 hover:bg-amber-500 hover:text-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600 text-sm transition">◀</button>
                    <button class="{{ $carrousel['name'] }}-next bg-gray-200 hover:bg-amber-500 hover:text-white rounded-full w-8 h-8 flex items-center justify-center text-gray-600 text-sm transition">▶</button>
                </div>
            </div>
            <div class="swiper {{ $carrousel['name'] }} rounded-xl">
                <div class="swiper-wrapper">
                    @foreach($carrousel['items'] as $item)
                    <div class="swiper-slide">
                        <div class="bg-gradient-to-br {{ $colors[$item[1]] }} rounded-xl p-4 text-white text-center relative shadow-md transform transition-all duration-300 hover:scale-105">
                            <h3 class="font-bold text-xl mb-2">{{ $item[0] }}</h3>
                            <p class="text-white/90 text-sm mb-3">{{ $item[2] }}</p>
                            <div class="relative">
                                <video class="w-full rounded-lg mb-3 video-swipe shadow-sm" muted playsinline>
                                    <source src="{{ asset('videos/'.$item[3].'.mp4') }}" type="video/mp4">
                                </video>
                                <button class="sound-btn absolute bottom-3 right-2 bg-black/50 rounded-full w-7 h-7 flex items-center justify-center text-white text-xs hover:bg-amber-500 transition">🔇</button>
                            </div>
                            <a href="#" class="inline-block bg-white text-gray-800 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-amber-500 hover:text-white transition shadow-sm">Voir le cours →</a>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination {{ $carrousel['name'] }}-pagination mt-3"></div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- ==================== SECTION À PROPOS ==================== --}}
<div id="a-propos" class="w-full px-4 sm:px-6 lg:px-8 mt-20 scroll-mt-24">
    <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-8 md:p-12 shadow-lg" data-aos="fade-up" data-aos-duration="1000">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 animate__animated animate__fadeIn">📖 À propos</h2>
            <p class="text-xl text-white/80 max-w-3xl mx-auto animate__animated animate__fadeInUp">Académie Numérique est une plateforme innovante de cours en ligne, accessible à tous, de la maternelle à la formation professionnelle.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16">
            @php
                $stats = [
                    ['icon' => '👨‍🎓', 'target' => '1250', 'suffix' => '+', 'label' => 'Apprenants inscrits', 'color' => 'from-slate-700 to-slate-900'],
                    ['icon' => '📚', 'target' => '24', 'suffix' => '', 'label' => 'Matières disponibles', 'color' => 'from-slate-700 to-slate-900'],
                    ['icon' => '🎓', 'target' => '156', 'suffix' => '', 'label' => 'Certificats délivrés', 'color' => 'from-slate-700 to-slate-900'],
                    ['icon' => '⭐', 'target' => '48', 'suffix' => '', 'label' => 'Note moyenne', 'color' => 'from-slate-700 to-slate-900']
                ];
            @endphp
            @foreach($stats as $index => $stat)
            <div data-aos="zoom-in" data-aos-delay="{{ 100 + $index * 100 }}" data-aos-duration="600" class="bg-gradient-to-br {{ $stat['color'] }} rounded-2xl p-6 text-center shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 hover:scale-105">
                <div class="text-5xl mb-3 animate__animated animate__bounceIn">{{ $stat['icon'] }}</div>
                <div class="text-4xl font-bold text-white"><span class="stat-number" data-target="{{ $stat['target'] }}" data-suffix="{{ $stat['suffix'] }}">0</span>{{ $stat['suffix'] == '+' ? '+' : ($stat['target'] == '48' ? '.8' : '') }}</div>
                <p class="text-white/90 text-sm mt-2">{{ $stat['label'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            @php
                $defis = [
                    ['icon' => '🎯', 'title' => 'Défis', 'text' => 'Garantir l\'accessibilité et la qualité des cours tout en assurant une expérience utilisateur fluide pour tous les apprenants.', 'color' => 'from-slate-700 to-slate-900'],
                    ['icon' => '🚀', 'title' => 'Objectif', 'text' => 'Rendre l\'éducation accessible à tous, simplifier l\'apprentissage et offrir une vue d\'ensemble claire des progrès.', 'color' => 'from-slate-700 to-slate-900'],
                    ['icon' => '🏆', 'title' => 'Résultat', 'text' => 'Déjà 1 250+ apprenants inscrits, 24 matières disponibles, et des certificats reconnus.', 'color' => 'from-slate-700 to-slate-900']
                ];
            @endphp
            @foreach($defis as $index => $defi)
            <div data-aos="fade-{{ $index == 0 ? 'right' : ($index == 1 ? 'up' : 'left') }}" data-aos-delay="{{ 100 + $index * 100 }}" data-aos-duration="800" class="bg-gradient-to-br {{ $defi['color'] }} rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="text-4xl mb-3 animate__animated animate__tada">{{ $defi['icon'] }}</div>
                <h3 class="text-xl font-bold text-white mb-2">{{ $defi['title'] }}</h3>
                <p class="text-white/90 text-sm">{{ $defi['text'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-8 border border-slate-700 transform transition-all duration-500 hover:scale-[1.02]" data-aos="flip-up" data-aos-duration="1000">
            <h3 class="text-2xl font-bold text-amber-400 mb-4 animate__animated animate__pulse">Notre mission</h3>
            <p class="text-slate-300 leading-relaxed">Académie Numérique est une plateforme innovante conçue pour faciliter l'apprentissage en ligne. À travers cette solution, nous visons à améliorer l'accès à l'éducation et la qualité des formations, en permettant aux apprenants de progresser à leur rythme. Nous proposons des cours interactifs, des vidéos de qualité et un suivi personnalisé pour garantir la réussite de chaque apprenant.</p>
        </div>
    </div>
</div>

{{-- ==================== SECTION NOS CERTIFICATS ==================== --}}
<div id="certificats-section" class="w-full px-4 sm:px-6 lg:px-8 mt-20 scroll-mt-24">
    <div class="text-center mb-12" data-aos="fade-up" data-aos-duration="800">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-4 animate__animated animate__fadeIn">📜 Nos certificats</h2>
        <p class="text-xl text-white/80 max-w-2xl mx-auto animate__animated animate__fadeInUp">Des certifications professionnelles reconnues pour valoriser vos compétences</p>
        <div class="w-24 h-1 bg-amber-500 mx-auto mt-4 rounded-full animate__animated animate__zoomIn"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
            $certificats = [
                ['icon' => 'fas fa-graduation-cap', 'title' => 'Certificat de compétence', 'desc' => 'Atteste de vos connaissances théoriques dans une matière spécifique', 'level' => 'Confirmé', 'color' => 'from-slate-700 to-slate-900'],
                ['icon' => 'fas fa-trophy', 'title' => 'Certificat de réussite', 'desc' => 'Récompense l\'obtention d\'une moyenne supérieure à 15/20', 'level' => 'Excellence', 'color' => 'from-slate-700 to-slate-900'],
                ['icon' => 'fas fa-calendar-check', 'title' => 'Certificat d\'assiduité', 'desc' => 'Valide la participation régulière à une formation complète', 'level' => 'Participation', 'color' => 'from-slate-700 to-slate-900'],
                ['icon' => 'fas fa-star', 'title' => 'Certificat Expert', 'desc' => 'Distinction décernée aux meilleurs apprenants de la plateforme', 'level' => 'Distinction', 'color' => 'from-slate-700 to-slate-900']
            ];
        @endphp
        @foreach($certificats as $index => $cert)
        <div data-aos="zoom-in" data-aos-delay="{{ 100 + $index * 100 }}" data-aos-duration="600" class="bg-white rounded-2xl p-6 text-center shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 hover:scale-105 border border-gray-100">
            <div class="w-20 h-20 mx-auto bg-gradient-to-br {{ $cert['color'] }} rounded-full flex items-center justify-center mb-4 shadow-md animate__animated animate__pulse">
                <i class="{{ $cert['icon'] }} text-3xl text-white"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $cert['title'] }}</h3>
            <p class="text-gray-600 text-sm mb-4">{{ $cert['desc'] }}</p>
            <div class="inline-block bg-amber-100 text-amber-700 rounded-full px-3 py-1 text-xs font-semibold hover:bg-amber-500 hover:text-white transition">Niveau : {{ $cert['level'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="mt-12 bg-gradient-to-r from-slate-800 to-slate-900 rounded-2xl p-6 text-center shadow-lg transform transition-all duration-500 hover:scale-105" data-aos="fade-up" data-aos-duration="800">
        <p class="text-slate-300"><i class="fas fa-info-circle text-amber-400 mr-2"></i>Tous nos certificats sont vérifiables en ligne et peuvent être partagés sur LinkedIn ou ajoutés à votre CV.</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 800, once: false, offset: 100 });
        
        new Swiper('.heroSwiper', {
            slidesPerView: 1, spaceBetween: 0, loop: true, autoplay: { delay: 5000, disableOnInteraction: false },
            effect: 'fade', fadeEffect: { crossFade: true },
            pagination: { el: '.hero-pagination', clickable: true, dynamicBullets: true },
            navigation: { nextEl: '.hero-next', prevEl: '.hero-prev' },
        });
        
        function setupAutoplayVideos(swiper) {
            let currentVideos = [];
            function pauseAllVideos() { currentVideos.forEach(v => v.pause()); }
            function playCurrentSlideVideo() {
                const activeSlide = swiper.slides[swiper.activeIndex];
                if (activeSlide) {
                    const video = activeSlide.querySelector('video');
                    if (video) { video.currentTime = 0; video.play().catch(e => console.log(e)); }
                }
            }
            function updateVideos() { pauseAllVideos(); playCurrentSlideVideo(); }
            currentVideos = Array.from(swiper.el.querySelectorAll('video'));
            swiper.on('slideChange', updateVideos);
            setTimeout(playCurrentSlideVideo, 100);
        }
        
        ['carrousel1', 'carrousel2', 'carrousel3', 'carrousel4'].forEach(name => {
            const swiper = new Swiper(`.${name}`, {
                slidesPerView: 1, spaceBetween: 0, loop: true, autoplay: { delay: 6000, disableOnInteraction: false },
                grabCursor: true, pagination: { el: `.${name}-pagination`, clickable: true, dynamicBullets: true },
                navigation: { nextEl: `.${name}-next`, prevEl: `.${name}-prev` },
            });
            setupAutoplayVideos(swiper);
        });
        
        document.querySelectorAll('.sound-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const video = this.closest('.relative').querySelector('video');
                if (video) {
                    if (video.muted) {
                        video.muted = false;
                        this.innerHTML = '🔊';
                        this.style.backgroundColor = '#f59e0b';
                    } else {
                        video.muted = true;
                        this.innerHTML = '🔇';
                        this.style.backgroundColor = 'rgba(0,0,0,0.5)';
                    }
                }
            });
        });
        
        document.querySelectorAll('.video-swipe').forEach(video => {
            video.addEventListener('click', function(e) { e.stopPropagation(); this.paused ? this.play() : this.pause(); });
        });
        
        function animateNumbers() {
            document.querySelectorAll('.stat-number').forEach(el => {
                const target = parseInt(el.getAttribute('data-target'));
                const suffix = el.getAttribute('data-suffix') || '';
                let current = 0;
                const increment = target / 50;
                const update = () => {
                    if (current < target) { current += increment; el.textContent = Math.floor(current) + suffix; requestAnimationFrame(update); }
                    else { el.textContent = target + suffix; }
                };
                const observer = new IntersectionObserver((entries) => { if (entries[0].isIntersecting) { update(); observer.disconnect(); } });
                observer.observe(el);
            });
        }
        setTimeout(animateNumbers, 500);
        
        // Animation glow sur les boutons
        const style = document.createElement('style');
        style.textContent = `
            @keyframes glow {
                0% { box-shadow: 0 0 5px #f59e0b; }
                50% { box-shadow: 0 0 20px #f59e0b; }
                100% { box-shadow: 0 0 5px #f59e0b; }
            }
            .btn-glow:hover {
                animation: glow 1s infinite;
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>
    body {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    }
    
    .heroSwiper { width: 100%; }
    .carrousel1, .carrousel2, .carrousel3, .carrousel4 { overflow: hidden; border-radius: 1rem; }
    .swiper-slide { height: auto; }
    .swiper-pagination-bullet { background-color: #ffffff; opacity: 0.5; }
    .swiper-pagination-bullet-active { background-color: #f59e0b; opacity: 1; transform: scale(1.2); transition: all 0.3s; }
    video { max-height: 180px; object-fit: cover; cursor: pointer; transition: transform 0.3s; }
    video:hover { transform: scale(1.02); }
    .sound-btn { cursor: pointer; backdrop-filter: blur(4px); border: none; transition: all 0.2s ease; }
    .sound-btn:hover { transform: scale(1.1); }
    .hero-next, .hero-prev { transition: all 0.3s ease; }
    .hero-next:hover, .hero-prev:hover { background-color: rgba(245, 158, 11, 0.6) !important; transform: scale(1.1); }
    .scroll-mt-24 { scroll-margin-top: 100px; }
    
    .card-hover {
        transition: all 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-4px);
    }
    
    /* Animation de flottement pour les icônes */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    .stat-card-icon {
        animation: float 3s ease-in-out infinite;
    }
    
    /* Effet de brillance au survol */
    .glow-effect {
        position: relative;
        overflow: hidden;
    }
    
    .glow-effect::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -60%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(245,158,11,0.3) 0%, transparent 70%);
        opacity: 0;
        transition: opacity 0.5s;
        pointer-events: none;
    }
    
    .glow-effect:hover::after {
        opacity: 1;
    }
</style>
@endpush