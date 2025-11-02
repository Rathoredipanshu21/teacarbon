<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Projects | Rlabb Innovation</title>
        <link rel="icon" type="image/png" href="Assets/favicon1.png">

    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    <style>
        /* Custom font families */
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden; /* Prevent horizontal scroll from AOS animations */
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .font-serif-display {
            font-family: 'Playfair Display', serif;
        }
        /* GSAP: Hide text before animation */
        .hero-line {
            overflow: hidden;
        }
        .hero-char, .hero-subtitle > * {
            opacity: 0;
            transform: translateY(100%);
        }

        /* Parallax-like window for images */
        .parallax-window {
            overflow: hidden;
            border-radius: 0.5rem;
            position: relative;
        }
        .parallax-image {
            object-fit: cover;
            width: 110%; /* Slightly oversized for movement */
            height: 110%; /* Slightly oversized for movement */
            position: absolute;
            top: -5%;
            left: -5%;
            transition: transform 0.8s ease-out;
        }
        
        /* Apply parallax effect on visible */
        [data-aos="parallax-scroll"] .parallax-image {
            transform: translateY(1rem) scale(1.05);
        }
        [data-aos="parallax-scroll"].aos-animate .parallax-image {
            transform: translateY(-1rem) scale(1);
        }

    </style>
</head>
<body class="bg-white text-gray-800 antialiased">
<?php include 'navbar.php'; ?>
    
    <header class="relative min-h-screen w-full flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1695693539338-785e59e2cb30?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fHRlYSUyMGZpZWxkc3xlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                 alt="A view of the Darjeeling hills at night"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black opacity-70"></div>
        </div>

        <div class="relative z-10 container mx-auto px-4 flex justify-center lg:justify-end">
            <div class="w-full max-w-2xl text-white text-center lg:text-right">
                
                <h1 class="hero-title text-4xl md:text-6xl lg:text-7xl font-serif-display font-bold leading-tight mb-6">
                    Driving Innovation for a Sustainable Darjeeling
                </h1>
                
                <div class="hero-subtitle text-lg md:text-xl text-gray-300">
                    <div>
                        Under Project Green Darjeeling, Rlabb Innovation Limited (UK) and its global
                        Research community platform Rlab.club have launched a series of transformative
                        technology-driven initiatives.
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="py-20 lg:py-32 bg-white overflow-hidden">
            <div class="container mx-auto px-4">

                <div class="max-w-3xl mx-auto text-center mb-16 lg:mb-24">
                    <span class="text-green-700 font-semibold uppercase tracking-wider" data-aos="fade-up">Project Green Darjeeling</span>
                    <h2 class="text-3xl md:text-5xl font-bold mt-2 text-gray-900" data-aos="fade-up" data-aos-delay="100">Our Project Pillars</h2>
                    <p class="text-lg text-gray-600 mt-4" data-aos="fade-up" data-aos-delay="200">
                        Each project aligns with our mission to make Darjeeling a global leader in climate-smart agriculture, carbon neutrality, and ESG excellence.
                    </p>
                </div>

                <div class="space-y-24 lg:space-y-32">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
                        <div class="p-4" data-aos="fade-right" data-aos-duration="800">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">01. Precision Agriculture</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Drone-Based Environmental Mapping</h3>
                            <p class="text-lg text-gray-700">Deploying next-gen AI-powered drones for high-resolution data on crop health, soil moisture, and more, enabling precision farming and reducing emissions.</p>
                        </div>
                        <div class="h-96 parallax-window" data-aos="parallax-scroll" data-aos-duration="1000">
                            <img src="https://images.unsplash.com/photo-1499512670907-145ba08fcc16?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fGRyb25lJTIwZGF0YXxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                                 alt="Drone aerial view" 
                                 class="parallax-image">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
                        <div class="h-96 parallax-window lg:order-2" data-aos="parallax-scroll" data-aos-duration="1000">
                            <img src="https://images.unsplash.com/photo-1701390544948-f88cadb4aa73?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8U2F0ZWxsaXRlJTIwSW1hZ2luZ3xlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                                 alt="Satellite view of land" 
                                 class="parallax-image">
                        </div>
                        <div class="p-4 lg:order-1" data-aos="fade-left" data-aos-duration="800">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">02. Climate Intelligence</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Satellite Imaging & Remote Sensing</h3>
                            <p class="text-lg text-gray-700">Integrating multispectral remote sensing to monitor land cover, deforestation, and biodiversity, feeding our climate intelligence framework.</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-16 items-center bg-green-50 p-8 lg:p-12 rounded-lg" data-aos="fade-up" data-aos-duration="800">
                        <div class="lg:col-span-1 flex justify-center" data-aos="zoom-in" data-aos-delay="200">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="lg:col-span-2">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">03. Governance</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">ESG Framework Implementation</h3>
                            <p class="text-lg text-gray-700">A proprietary ESG Scorecard System to evaluate tea estates on sustainability, enhancing brand image and investor confidence.</p>
                        </div>
                    </div>

                    <div class="text-center py-16">
                        <div class="max-w-2xl mx-auto" data-aos="fade-up">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">04. Climate Monetization</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Carbon Credit & Climate Monetization</h3>
                            <p class="text-lg text-gray-700">Combining drone and satellite data to calculate and verify carbon sequestration, generating tradable carbon credits for producers.</p>
                        </div>
                        <div class="relative h-96 max-w-4xl mx-auto mt-12">
                            <img src="https://images.unsplash.com/photo-1742415888265-d5044039d8e6?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Q2FyYm9uJTIwY3JlZGl0JTIwY2VydGlmaWNhdGV8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" 
                                 alt="Carbon credit certificate" 
                                 class="absolute top-0 left-1/2 -translate-x-3/4 w-3/5 h-auto object-cover rounded-lg shadow-xl -rotate-6"
                                 data-aos="fade-up-right" data-aos-duration="1000">
                            <img src="https://plus.unsplash.com/premium_photo-1661409437370-b20b91026692?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZGF0YSUyMHZlcmlmaWNhdGlvbnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                                 alt="Data verification" 
                                 class="absolute bottom-0 left-1/2 -translate-x-1/4 w-1/2 h-auto object-cover rounded-lg shadow-2xl border-4 border-white rotate-3"
                                 data-aos="fade-up-left" data-aos-duration="1000" data-aos-delay="300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
                        <div class="p-4" data-aos="fade-right" data-aos-duration="800">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">05. R&D Hub</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Smart Soil & Climate Laboratory</h3>
                            <p class="text-lg text-gray-700">An advanced agritech research center analyzing soil organic carbon, microbial activity, and climate effects to design region-specific solutions.</p>
                        </div>
                        <div class="h-96 parallax-window" data-aos="parallax-scroll" data-aos-duration="1000">
                            <img src="https://plus.unsplash.com/premium_photo-1664301324141-c7f0229ca1bb?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8U29pbCUyMGxhYm9yYXRvcnl8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600s" 
                                 alt="Soil laboratory" 
                                 class="parallax-image">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-16 items-center">
                        <div class="lg:col-span-3" data-aos="fade-right" data-aos-duration="800">
                            <img src="https://plus.unsplash.com/premium_photo-1730133744101-9ccb86a3eddf?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8TWFjaGluZSUyMGxlYXJuaW5nJTIwYWJzdHJhY3R8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" 
                                 alt="Machine learning abstract" 
                                 class="rounded-lg shadow-2xl transform rotate-1 transition-all duration-500 hover:rotate-0 hover:scale-105"
                                 data-aos="zoom-in" data-aos-duration="1000">
                        </div>
                        <div class="lg:col-span-2" data-aos="fade-left" data-aos-duration="800">
                             <span class="text-green-700 font-semibold uppercase tracking-wider">06. Predictive Sustainability</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">AI and Data Analytics</h3>
                            <p class="text-lg text-gray-700">Harnessing machine learning to forecast climate risks, optimize irrigation, and estimate carbon absorption, creating a digital model of each estate.</p>
                        </div>
                    </div>

                    <div class="text-center py-16">
                        <div class="max-w-2xl mx-auto" data-aos="fade-up">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">07. Human Capital</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Community Empowerment & Skill Development</h3>
                            <p class="text-lg text-gray-700">Training local youth and workers in drone operation, data collection, and digital mapping, including women-led sustainability programs.</p>
                        </div>
                        <div class="relative h-96 max-w-4xl mx-auto mt-12">
                            <img src="https://plus.unsplash.com/premium_photo-1681911314376-66f3bd0d67a7?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8Q29tbXVuaXR5JTIwdHJhaW5pbmclMjBzZXNzaW9ufGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" 
                                 alt="Community training session" 
                                 class="absolute top-0 left-1/2 -translate-x-3/4 w-3/5 h-auto object-cover rounded-lg shadow-xl -rotate-3"
                                 data-aos="fade-up-right" data-aos-duration="1000">
                            <img src="https://images.unsplash.com/photo-1758414083974-9894c0e3a0ef?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8R3JlZW4lMjBza2lsbCUyMGRldmVsb3BtZW50fGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" 
                                 alt="Green skill development" 
                                 class="absolute bottom-0 left-1/2 -translate-x-1/4 w-1/2 h-auto object-cover rounded-lg shadow-2xl border-4 border-white rotate-6"
                                 data-aos="fade-up-left" data-aos-duration="1000" data-aos-delay="300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-16 items-center">
                         <div class="lg:col-span-2 lg:order-2" data-aos="fade-left" data-aos-duration="800">
                             <span class="text-green-700 font-semibold uppercase tracking-wider">08. Green Infrastructure</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Renewable Energy & Low-Emission Infrastructure</h3>
                            <p class="text-lg text-gray-700">Promoting solar microgrids, biogas units, and low-emission machinery to reduce fossil fuel dependency.</p>
                        </div>
                        <div class="lg:col-span-3 lg:order-1" data-aos="fade-right" data-aos-duration="800">
                            <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8c29sYXIlMjBwYW5lbHxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                                 alt="Solar panels" 
                                 class="rounded-lg shadow-2xl transform -rotate-1 transition-all duration-500 hover:rotate-0 hover:scale-105"
                                 data-aos="zoom-in" data-aos-duration="1000">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
                        <div class="p-4" data-aos="fade-right" data-aos-duration="800">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">09. Biodiversity</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Eco-Tourism & Biodiversity Restoration</h3>
                            <p class="text-lg text-gray-700">Investing in eco-restoration, replanting native species, and developing carbon-positive tea trails to promote conservation and local employment.</p>
                        </div>
                        <div class="h-96 parallax-window" data-aos="parallax-scroll" data-aos-duration="1000">
                            <img src="https://plus.unsplash.com/premium_photo-1697916960017-9f2fd00f8c56?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fEZvcmVzdCUyMHJlc3RvcmF0aW9ufGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" 
                                 alt="Forest restoration" 
                                 class="parallax-image">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-16 items-center bg-green-50 p-8 lg:p-12 rounded-lg" data-aos="fade-up" data-aos-duration="800">
                        <div class="lg:col-span-1 flex justify-center" data-aos="zoom-in" data-aos-delay="200">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                 <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2h10a2 2 0 002-2v-1a2 2 0 012-2h1.945M10 3.342l1.352-1.352a.5.5 0 01.707 0l1.352 1.352M10 3.342V6.658m4 0V3.342m0 3.316l-1.352-1.352a.5.5 0 00-.707 0L10 3.342m4 0V6.658M3 10l-1.352 1.352a.5.5 0 000 .707L3 13.414M3 10V6.658m0 3.342h1.945m16.11 0H21m0 0l1.352 1.352a.5.5 0 010 .707L21 13.414m0-3.342V6.658" />
                             </svg>
                        </div>
                        <div class="lg:col-span-2">
                            <span class="text-green-700 font-semibold uppercase tracking-wider">10. Global Impact</span>
                            <h3 class="text-3xl md:text-4xl font-bold mt-4 mb-6 text-gray-900">Global Partnership & Policy Advocacy</h3>
                            <p class="text-lg text-gray-700">Collaborating with international organizations, universities, and investors to align local practices with global standards and influence policy.</p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-20 lg:py-32 bg-green-800 text-white">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 class="text-3xl md:text-4xl font-bold mb-6" data-aos="fade-up">Our Commitment to the Future</h2>
                    <p class="text-lg md:text-xl text-green-100" data-aos="fade-up" data-aos-delay="100">
                        Through these ten integrated project pillars, Rlabb Innovation Limited (UK) is redefining how technology, research, and community can work together for environmental restoration and economic transformation. Project Green Darjeeling stands as a beacon of hope—proving that when innovation meets tradition, the result is a sustainable legacy for generations to come.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/SplitText.min.js"></script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800, // animation duration
            once: true,     // whether animation should happen only once
            offset: 100,    // offset (in px) from the original trigger point
        });

        // GSAP Hero Animation
        document.addEventListener("DOMContentLoaded", function() {
            gsap.registerPlugin(SplitText);

            let split = new SplitText(".hero-title", { type: "lines,chars" });
            let chars = split.chars; 
            let subtitle = document.querySelector(".hero-subtitle > div");

            let tl = gsap.timeline();

            tl.from(chars, {
                duration: 0.8,
                opacity: 0,
                y: 100,
                ease: "power4.out",
                stagger: 0.03,
            }, 0.5); 

            tl.to(subtitle, {
                duration: 1.2,
                opacity: 1,
                y: 0,
                ease: "power4.out",
            }, 1);
        });
    </script>

</body>
</html>