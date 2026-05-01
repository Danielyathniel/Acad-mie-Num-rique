<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Académie Numérique - Apprenez à votre rythme</title>
    
    <!-- Tailwind CSS + Google Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a1a2e 0%, #0d2b3e 100%);
            min-height: 100vh;
        }
        html {
            scroll-behavior: smooth;
        }
        
        /* Animations personnalisées */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }
        .fade-in-left { animation: fadeInLeft 0.8s ease-out forwards; }
        .fade-in-right { animation: fadeInRight 0.8s ease-out forwards; }
        .zoom-in { animation: zoomIn 0.6s ease-out forwards; }
        .float-animation { animation: float 3s ease-in-out infinite; }
        .pulse-on-hover:hover { animation: pulse 0.5s ease-in-out; }
        
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .shine-effect {
            position: relative;
            overflow: hidden;
        }
        .shine-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -60%;
            width: 200%;
            height: 200%;
            background: linear-gradient(115deg, rgba(255,255,255,0) 10%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 90%);
            transform: rotate(25deg);
            transition: all 0.6s;
            opacity: 0;
        }
        .shine-effect:hover::after {
            left: 100%;
            opacity: 1;
        }
        
        /* Couleur professionnelle */
        .bg-primary { background-color: #0d2b3e; }
        .text-primary { color: #0d2b3e; }
        .bg-accent { background-color: #c9a03d; }
        .text-accent { color: #c9a03d; }
        
        .btn-gold {
            background: linear-gradient(135deg, #c9a03d 0%, #a0762a 100%);
            transition: all 0.3s ease;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #d4b05c 0%, #b89035 100%);
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(201, 160, 61, 0.3);
        }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased">

    {{-- HEADER MODERNISÉ --}}
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <a href="{{ url('/') }}" class="flex items-center space-x-3">
                    <div class="bg-gradient-to-r from-[#0d2b3e] to-[#1a4a6f] rounded-xl w-10 h-10 flex items-center justify-center shadow-lg">
                        <span class="text-white text-xl font-bold">AN</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl text-gray-800">Académie <span class="text-[#c9a03d]">Numérique</span></h1>
                        <p class="text-xs text-gray-400 hidden sm:block">Plateforme de cours en ligne</p>
                    </div>
                </a>

                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-[#c9a03d] font-medium transition duration-300">Accueil</a>
                    <a href="{{ url('/#a-propos') }}" class="text-gray-600 hover:text-[#c9a03d] font-medium transition duration-300">À propos</a>
                    <a href="{{ url('/#certificats-section') }}" class="text-gray-600 hover:text-[#c9a03d] font-medium transition duration-300">Certificat</a>
                </nav>

                <div class="hidden md:flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="btn-gold text-white px-6 py-2.5 rounded-xl font-semibold shadow-md transition-all duration-300 flex items-center gap-2">
                            <i class="fas fa-sign-in-alt"></i> Connexion
                        </a>
                    @else
                        <a href="{{ route('tableau-bord') }}" class="flex items-center space-x-2 text-gray-700 hover:text-[#c9a03d]">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span class="font-medium">Tableau de bord</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 font-medium transition">Déconnexion</button>
                        </form>
                    @endguest
                </div>

                <div class="md:hidden">
                    <button id="menuBtn" class="text-gray-600 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <div id="mobileMenu" class="hidden md:hidden pb-6 border-t border-gray-100 mt-2">
                <div class="flex flex-col space-y-4 pt-4">
                    <a href="{{ url('/') }}" class="text-gray-600 hover:text-[#c9a03d] font-medium py-2 transition">Accueil</a>
                    <a href="{{ url('/#a-propos') }}" class="text-gray-600 hover:text-[#c9a03d] font-medium py-2 transition">À propos</a>
                    <a href="{{ url('/#certificats-section') }}" class="text-gray-600 hover:text-[#c9a03d] font-medium py-2 transition">Certificat</a>
                    <div class="pt-4 border-t border-gray-100">
                        @guest
                            <a href="{{ route('login') }}" class="block btn-gold text-white px-4 py-2 rounded-xl text-center font-semibold mt-2">Connexion</a>
                        @else
                            <a href="{{ route('tableau-bord') }}" class="block text-gray-600 hover:text-[#c9a03d] py-2">Tableau de bord</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-red-500 w-full text-left py-2">Déconnexion</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#061a28] text-white pt-12 pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="bg-gradient-to-r from-[#c9a03d] to-[#a0762a] rounded-lg w-8 h-8 flex items-center justify-center">
                            <span class="text-white text-sm font-bold">AN</span>
                        </div>
                        <span class="font-bold text-lg">Académie Numérique</span>
                    </div>
                    <p class="text-gray-300 text-sm mb-4">Plateforme de cours en ligne pour apprendre à votre rythme, où que vous soyez.</p>
                    <p class="text-gray-300 text-sm">
                        <i class="fas fa-map-marker-alt mr-2 text-[#c9a03d]"></i> Cotonou, Bénin<br>
                        <i class="fas fa-phone mr-2 text-[#c9a03d]"></i> (+229) 01 23 45 67 89<br>
                        <i class="fas fa-envelope mr-2 text-[#c9a03d]"></i> contact@academie-numerique.bj
                    </p>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4 border-l-3 border-[#c9a03d] pl-3">Liens utiles</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ url('/') }}" class="text-gray-300 hover:text-[#c9a03d] transition">Accueil</a></li>
                        <li><a href="{{ url('/#a-propos') }}" class="text-gray-300 hover:text-[#c9a03d] transition">À propos</a></li>
                        <li><a href="{{ url('/#certificats-section') }}" class="text-gray-300 hover:text-[#c9a03d] transition">Certificat</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Conditions d'utilisation</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Politique de confidentialité</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4 border-l-3 border-[#c9a03d] pl-3">Liens internes</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Ministère de l'Éducation</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Direction des Examens</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Direction de la Planification</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Direction des Systèmes d'Information</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-lg mb-4 border-l-3 border-[#c9a03d] pl-3">Liens externes</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Gouvernement du Bénin</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Présidence de la République</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">Plateforme e-Service Public</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#c9a03d] transition">#AskGouvBénin</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-6 mt-6 text-center">
                <p class="text-gray-400 text-sm">Équipe de Développement</p>
                <p class="text-gray-300 text-sm">Académie Numérique | Tous droits réservés</p>
                <p class="text-gray-500 text-xs mt-2">© 2026 Académie Numérique</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('menuBtn')?.addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenu) mobileMenu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>