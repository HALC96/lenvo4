<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santé Shop - Votre boutique médicale</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        
        /* Hero Section & Background */
        .hero-section {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            background-size: cover;
            background-position: center;
        }

        .hero-background.active {
            opacity: 1;
        }

        .hero-background::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        /* Carousel */
        #carousel {
            position: relative;
            overflow: hidden;
            height: 600px;
        }

        @media (max-width: 768px) {
            #carousel {
                height: 500px;
            }
        }

        @media (max-width: 640px) {
            #carousel {
                height: 400px;
            }
        }

        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transform: translateX(100%);
            transition: all 0.5s ease-in-out;
        }

        .carousel-slide.active {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }

        .carousel-slide.previous {
            transform: translateX(-100%);
        }

        .carousel-slide.next {
            transform: translateX(100%);
        }
    </style>
</head>
<body class="bg-white">
    <!-- Hero Section -->
    <div class="hero-section">
        <!-- Images d'arrière-plan -->
        <div class="hero-background active" style="background-image: url('images/slide1.jpg')"></div>
        <div class="hero-background" style="background-image: url('images/slide2.jpg')"></div>
        <div class="hero-background" style="background-image: url('images/slide3.jpg')"></div>
        <div class="hero-background" style="background-image: url('images/slide4.jpg')"></div>

        <!-- Navigation -->
        <!-- Navigation avec le fond gris clair exact -->
        <nav class="fixed top-0 left-0 right-0 z-50 py-2 bg-[#999999]/80">
    <div class="max-w-7xl mx-auto px-6 md:px-12 xl:px-6">
        <div class="flex flex-wrap items-center justify-between py-2 gap-6 md:py-4 md:gap-0 relative">
            <input aria-hidden="true" type="checkbox" name="toggle_nav" id="toggle_nav" class="hidden peer">
            
            <!-- Logo Section -->
            <div class="relative z-20 w-full flex justify-between lg:w-max md:px-0">
                <a href="#" aria-label="logo" class="flex items-center space-x-3">
                    <!-- Logo SVG -->
                    <svg width="40" height="40" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="logoGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#4CAF50;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#2E7D32;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <!-- Hexagon Background -->
                        <path d="M60 10 L110 35 L110 85 L60 110 L10 85 L10 35 Z" 
                              fill="url(#logoGradient)" />
                        <!-- PL Letters -->
                        <text x="30" y="75" 
                              font-family="Arial" 
                              font-weight="900" 
                              font-size="40" 
                              fill="white">PL</text>
                    </svg>
                    <!-- Company Name -->
                    <div class="text-white font-bold">
                        <span class="block text-lg">PRISCA</span>
                        <span class="block text-sm text-emerald-300">LENVO</span>
                    </div>
                </a>

                <!-- Mobile Menu Button -->
                <div class="relative flex items-center lg:hidden max-h-10">
                    <label role="button" for="toggle_nav" aria-label="hamburger" class="relative p-6 -mr-6">
                        <div id="line" class="m-auto h-0.5 w-5 rounded bg-white transition duration-300"></div>
                        <div id="line2" class="m-auto mt-2 h-0.5 w-5 rounded bg-white transition duration-300"></div>
                    </label>
                </div>
            </div>

            <!-- Dark Overlay for Mobile -->
            <div aria-hidden="true" class="fixed z-10 inset-0 h-screen w-screen bg-black/70 backdrop-blur-2xl origin-bottom scale-y-0 transition duration-500 peer-checked:origin-top peer-checked:scale-y-100 lg:hidden"></div>

            <!-- Navigation Menu -->
            <div class="flex-col z-20 flex-wrap gap-6 p-8 rounded-3xl border border-gray-100 bg-white shadow-2xl shadow-gray-600/10 justify-end w-full invisible opacity-0 translate-y-1 absolute top-full left-0 transition-all duration-300 scale-95 origin-top 
                        lg:relative lg:scale-100 lg:peer-checked:translate-y-0 lg:translate-y-0 lg:flex lg:flex-row lg:items-center lg:gap-0 lg:p-0 lg:bg-transparent lg:w-7/12 lg:visible lg:opacity-100 lg:border-none
                        peer-checked:scale-100 peer-checked:opacity-100 peer-checked:visible lg:shadow-none">
               
                <!-- Main Navigation Links -->
      <!-- Main Navigation Links -->
<div class="text-gray-600 lg:pr-4 lg:w-auto w-full lg:pt-0">
    <ul class="tracking-wide font-medium lg:text-sm flex-col flex lg:flex-row gap-6 lg:gap-0">
        <li>
            <a href="#" class="block md:px-4 py-2 text-xl text-white font-semibold transition-all duration-300 hover:bg-emerald-500 hover:text-white rounded-lg">
                Accueil
            </a>
        </li>

        <li>
            <a href="#" class="block md:px-4 py-2 text-xl text-white font-semibold transition-all duration-300 hover:bg-emerald-500 hover:text-white rounded-lg">
                Boutique
            </a>
        </li>
        
        <li>
            <a href="#" class="block md:px-4 py-2 text-xl text-white font-semibold transition-all duration-300 hover:bg-emerald-500 hover:text-white rounded-lg">
                A propos
            </a>
        </li>
        
        <li>
            <a href="#" class="block md:px-4 py-2 text-xl text-white font-semibold transition-all duration-300 hover:bg-emerald-500 hover:text-white rounded-lg">
                Blog
            </a>
        </li>
        <li>
            <a href="#" class="block md:px-4 py-2 text-xl text-white font-semibold transition-all duration-300 hover:bg-emerald-500 hover:text-white rounded-lg">
                Consultations
            </a>
        </li>
    </ul>
</div>

                <!-- Action Buttons -->
 <div class="flex items-center space-x-4 ml-auto">
  

   <!-- Login Button -->
   <a href="#" class="inline-flex items-center justify-center px-4 py-2 text-base font-medium text-white bg-emerald-500 border border-transparent rounded-md hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
       Login
   </a>
</div>

            </div>
        </div>
    </div>
</nav>

<script>
    // Initialize Lucide icons
    lucide.createIcons();
</script>
        <!-- Carousel Section -->
        <div class="container mx-auto px-4 relative hero-content pt-8 md:pt-12">
            <!-- Boutons de navigation -->
            <button onclick="prevSlide()" class="absolute left-2 md:left-4 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 p-2 rounded-full z-20">
                <i data-lucide="chevron-left" class="w-5 h-5 md:w-6 md:h-6 text-white"></i>
            </button>
            <button onclick="nextSlide()" class="absolute right-2 md:right-4 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 p-2 rounded-full z-20">
                <i data-lucide="chevron-right" class="w-5 h-5 md:w-6 md:h-6 text-white"></i>
            </button>

            <div id="carousel" class="relative">
                <!-- Slide 1 -->
                <div class="carousel-slide active">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center py-8 md:py-16 px-4 md:px-0">
                        <div class="text-white text-center md:text-left">
                            <div class="mb-2 md:mb-4 text-sm md:text-base"># Medical Store Template</div>
                            <h1 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6">OPPORTUNITÉ DE SANTÉ ET D'AFFAIRE</h1>
                            <p class="text-base md:text-lg mb-6 md:mb-8">
                                Medicia as always focused on the best treatments with affordable price through the best medical services.
                            </p>
                            <div class="flex flex-col sm:flex-row justify-center md:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                                <a href="shop.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">SHOP NOW</a>
                                <a href="about.php" class="bg-white/20 hover:bg-white/30 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">LEARN MORE</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-slide">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center py-8 md:py-16 px-4 md:px-0">
                        <div class="text-white text-center md:text-left">
                            <div class="mb-2 md:mb-4 text-sm md:text-base"># Produits Naturels</div>
                            <h1 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6">DÉCOUVREZ NOS PRODUITS BIO</h1>
                            <p class="text-base md:text-lg mb-6 md:mb-8">
                                Une large gamme de produits naturels et biologiques pour votre bien-être quotidien.
                            </p>
                            <div class="flex flex-col sm:flex-row justify-center md:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                                <a href="shop.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">VOIR LES PRODUITS</a>
                                <a href="about.php" class="bg-white/20 hover:bg-white/30 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">EN SAVOIR PLUS</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-slide">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center py-8 md:py-16 px-4 md:px-0">
                        <div class="text-white text-center md:text-left">
                            <div class="mb-2 md:mb-4 text-sm md:text-base"># Santé & Bien-être</div>
                            <h1 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6">PRENEZ SOIN DE VOTRE SANTÉ</h1>
                            <p class="text-base md:text-lg mb-6 md:mb-8">
                                Des conseils d'experts et des produits de qualité pour une vie plus saine.
                            </p>
                            <div class="flex flex-col sm:flex-row justify-center md:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                                <a href="shop.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">COMMENCER</a>
                                <a href="blog.php" class="bg-white/20 hover:bg-white/30 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">NOS CONSEILS</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 4 -->
                <div class="carousel-slide">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-center py-8 md:py-16 px-4 md:px-0">
                        <div class="text-white text-center md:text-left">
                            <div class="mb-2 md:mb-4 text-sm md:text-base"># Offres Spéciales</div>
                            <h1 class="text-3xl md:text-5xl font-bold mb-4 md:mb-6">PROFITEZ DE NOS PROMOTIONS</h1>
                            <p class="text-base md:text-lg mb-6 md:mb-8">
                                Des offres exclusives sur une sélection de produits de santé et de bien-être.
                            </p>
                            <div class="flex flex-col sm:flex-row justify-center md:justify-start space-y-4 sm:space-y-0 sm:space-x-4">
                                <a href="promotions.php" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">VOIR LES OFFRES</a>
                                <a href="newsletter.php" class="bg-white/20 hover:bg-white/30 text-white px-6 md:px-8 py-2 md:py-3 rounded text-sm md:text-base">NEWSLETTER</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Indicateurs -->
                <div class="absolute bottom-4 md:bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-1 md:space-x-2 z-20">
                    <button onclick="goToSlide(0)" class="w-2 h-2 md:w-3 md:h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition-opacity duration-200"></button>
                    <button onclick="goToSlide(1)" class="w-2 h-2 md:w-3 md:h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition-opacity duration-200"></button>
                    <button onclick="goToSlide(2)" class="w-2 h-2 md:w-3 md:h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition-opacity duration-200"></button>
                    <button onclick="goToSlide(3)" class="w-2 h-2 md:w-3 md:h-3 rounded-full bg-white opacity-50 hover:opacity-100 transition-opacity duration-200"></button>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Section Products -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-700 mb-4">Catégorie des produits</h2>
            <p class="text-gray-600">Shopping Over $59 or first purchase you will get 100% free shipping</p>
        </div>

        <!-- Tabs -->
        <div class="flex justify-center mb-12">
            <div class="flex space-x-8 border-b">
                <button class="text-emerald-500 border-b-2 border-emerald-500 pb-4 px-4">Popular Items</button>
                <button class="text-gray-500 hover:text-emerald-500 pb-4 px-4">Top Rated</button>
                <button class="text-gray-500 hover:text-emerald-500 pb-4 px-4">Trending Items</button>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-12">
            <!-- Product Card 1 -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow duration-300">
                <div class="relative">
                    <img src="images/first-aid.jpg" alt="First Aid Kit" class="w-full h-64 object-cover">
                    <div class="absolute top-4 left-4 flex space-x-2">
                        <span class="bg-[#7CC9C4] text-white px-3 py-1 rounded-full text-sm">-19%</span>
                        <span class="bg-[#7CC9C4] text-white px-3 py-1 rounded-full text-sm">NEW</span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">First Medicine Aid Kit</h3>
                    <p class="text-emerald-500 font-bold">$29.50</p>
                </div>
            </div>

            <!-- Product Card 2 -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow duration-300">
                <div class="relative">
                    <img src="images/medicine-bottle.jpg" alt="Digital Temperature meter" class="w-full h-64 object-cover">
                    <div class="absolute top-4 left-4">
                        <span class="bg-[#7CC9C4] text-white px-3 py-1 rounded-full text-sm">-20%</span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Digital Temparature meter</h3>
                    <p class="text-emerald-500 font-bold">$39.00</p>
                </div>
            </div>

            <!-- Product Card 3 -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow duration-300">
                <div class="relative">
                    <img src="images/mask.jpg" alt="Surgical Face Mask" class="w-full h-64 object-cover">
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Surgical Face Mask</h3>
                    <p class="text-emerald-500 font-bold">$39.00</p>
                </div>
            </div>

            <!-- Product Card 4 -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow duration-300">
                <div class="relative">
                    <img src="images/thermometer.jpg" alt="Digital Temperature meter" class="w-full h-64 object-cover">
                    <div class="absolute top-4 left-4">
                        <span class="bg-[#7CC9C4] text-white px-3 py-1 rounded-full text-sm">SALE</span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Digital Temparature meter</h3>
                    <p class="text-emerald-500 font-bold">$39.50</p>
                </div>
            </div>
        </div>

        <!-- View All Button -->
        <div class="text-center">
            <a href="#" class="inline-block px-8 py-3 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition-colors duration-300 uppercase text-sm font-medium">
                View All
            </a>
        </div>
    </div>
</section>

<!-- Product Carousel Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="relative">
            <!-- Navigation Arrows -->
            <button class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-6 w-12 h-12 rounded-full bg-white shadow-lg flex items-center justify-center text-emerald-500 z-10 hover:bg-emerald-50 transition-colors">
                <i data-lucide="chevron-left" class="w-6 h-6"></i>
            </button>
            
            <button class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-6 w-12 h-12 rounded-full bg-white shadow-lg flex items-center justify-center text-emerald-500 z-10 hover:bg-emerald-50 transition-colors">
                <i data-lucide="chevron-right" class="w-6 h-6"></i>
            </button>

            <!-- Carousel Container -->
            <div class="overflow-hidden">
                <div class="flex space-x-6 transition-transform duration-300" id="productSlider">
                    <!-- Product 1 -->
                    <div class="min-w-[280px] bg-gray-50 rounded-lg overflow-hidden">
                        <div class="relative">
                            <img src="images/aloe-vera.jpg" alt="Aloevera Food Supliment" class="w-full h-64 object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Aloevera Food Supliment</h3>
                            <p class="text-emerald-500 font-bold">$39.50</p>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="min-w-[280px] bg-gray-50 rounded-lg overflow-hidden">
                        <div class="relative">
                            <img src="images/first-aid.jpg" alt="First Medicine Aid Kit" class="w-full h-64 object-cover">
                            <div class="absolute top-4 left-4 flex space-x-2">
                                <span class="bg-[#7CC9C4] text-white px-3 py-1 rounded-full text-sm">-19%</span>
                                <span class="bg-[#7CC9C4] text-white px-3 py-1 rounded-full text-sm">NEW</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">First Medicine Aid Kit</h3>
                            <p class="text-emerald-500 font-bold">$29.50</p>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="min-w-[280px] bg-gray-50 rounded-lg overflow-hidden">
                        <div class="relative">
                            <img src="images/pill-bottle.jpg" alt="Digital Temperature meter" class="w-full h-64 object-cover">
                            <div class="absolute top-4 left-4">
                                <span class="bg-[#7CC9C4] text-white px-3 py-1 rounded-full text-sm">-20%</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Digital Temperature meter</h3>
                            <p class="text-emerald-500 font-bold">$39.00</p>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="min-w-[280px] bg-gray-50 rounded-lg overflow-hidden">
                        <div class="relative">
                            <img src="images/mask.jpg" alt="Surgical Face Mask" class="w-full h-64 object-cover">
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Surgical Face Mask</h3>
                            <p class="text-emerald-500 font-bold">$39.00</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    
    <script>
        
        lucide.createIcons();

        // Gestion du menu mobile
        function toggleMobileMenu() {
            const menu = document.getElementById('mainMenu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
            }
        }

        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const backgrounds = document.querySelectorAll('.hero-background');
        let slideInterval;
        const totalSlides = slides.length;

        function updateSlidePositions() {
            // Mise à jour des slides
            slides.forEach((slide, index) => {
                slide.classList.remove('active', 'previous', 'next');
                if (index === currentSlide) {
                    slide.classList.add('active');
                } else if (index < currentSlide) {
                    slide.classList.add('previous');
                } else {
                    slide.classList.add('next');
                }
            });

            // Mise à jour des arrière-plans
            backgrounds.forEach((bg, index) => {
                if (index === currentSlide) {
                    bg.classList.add('active');
                } else {
                    bg.classList.remove('active');
                }
            });

            updateIndicators();
        }

        function showSlide(index) {
            currentSlide = (index + totalSlides) % totalSlides;
            updateSlidePositions();
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
            resetInterval();
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
            resetInterval();
        }

        function goToSlide(index) {
            showSlide(index);
            resetInterval();
        }

        function updateIndicators() {
            const indicators = document.querySelectorAll('.absolute.bottom-8 button');
            indicators.forEach((indicator, index) => {
                if (index === currentSlide) {
                    indicator.classList.remove('opacity-50');
                    indicator.classList.add('opacity-100');
                } else {
                    indicator.classList.add('opacity-50');
                    indicator.classList.remove('opacity-100');
                }
            });
        }

        function startInterval() {
            slideInterval = setInterval(nextSlide, 5000);
        }

        function resetInterval() {
            clearInterval(slideInterval);
            startInterval();
        }

        // Initialisation
        updateSlidePositions();
        startInterval();

        // Gestion du hover
        const carousel = document.getElementById('carousel');
        carousel.addEventListener('mouseenter', () => clearInterval(slideInterval));
        carousel.addEventListener('mouseleave', startInterval);
        
    </script>
</body>
</html>