<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Tea Carbon</title>
    <link rel="icon" type="image/png" href="Assets/favicon1.png">

    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- GSAP (Animation) CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <!-- Google Fonts (Using Manrope from your original file) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Base styling from your original file */
        body {
            background-color: #ffffff;
            color: #0d2a1a; /* text-forest-deep */
            font-family: 'Manrope', 'Inter', sans-serif;
            scroll-behavior: smooth;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden; /* Prevent horizontal scroll */
        }
        .text-forest-deep { color: #0d2a1a; }
        .text-accent-bright { color: #22c55e; } /* Bright Green 500 */
        .bg-accent-light { background-color: #f0fdf4; } /* Light Green 50 */
        .bg-forest-dark { background-color: #0d2a1a; }
        .bg-forest-green { background-color: #1a472a; } /* Darker green */
        
        /* Custom text shadow for hero */
        .text-shadow-custom {
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-white text-forest-deep">

 <?php include 'navbar.php'; ?>   
    
    <!-- 
      ===========================================
      SECTION 1: HERO (REMAINS THE SAME)
      ===========================================
    -->
    <section class="hero-section h-screen w-full relative overflow-hidden">
        
        <div class="hero-text absolute inset-0 z-10 flex flex-col justify-center items-center text-forest-deep pointer-events-none p-4">
           <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-center text-shadow-custom leading-tight" style="color: #ffffff;">Project Green Darjeeling</h1>
            <p class="text-lg md:text-xl mt-6 font-light text-center max-w-3xl text-gray-700" style="color: #ffffff;">
                A pioneering climate-tech mission by Rlabb Innovation Limited (UK) to transform Darjeeling’s tea ecosystem into a model of global sustainability.
            </p>
        </div>

        <!-- Background Image -->
        <img 
            src="Assets/aboutbg.jpg" 
            alt="Light green landscape representing Darjeeling"
            class="hero-image absolute inset-0 w-full h-full object-cover"
        >
    </section>
    
    <!-- 
      ===========================================
      NEW "SUPER SEXY" MAIN CONTENT
      ===========================================
    -->
    <main class="w-full bg-white relative z-20"> <!-- This z-20 is important! -->

        <!-- 
          SECTION 2: CORE MISSION
          "Unique Design": "Super stylish" 3D image collage
          "Lots of GSAP": Text staggers in, images move/scale on scroll
        -->
        <section class="core-mission-section py-24 sm:py-32 bg-white">
            <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Left: Text Content -->
                <div class="text-content-container">
                    <h2 class="gsap-line text-4xl font-bold tracking-tight text-forest-deep sm:text-5xl">About Rlabb Innovation & Project Green Darjeeling</h2>
                    <p class="gsap-line mt-6 text-lg leading-8 text-gray-700">
                        Project Green Darjeeling is a flagship environmental and socio-economic transformation initiative launched by Rlabb Innovation Limited (UK) under its global research and innovation platform, Rlab.club.
                    </p>
                    <p class="gsap-line mt-4 text-lg leading-8 text-gray-700">
                        The project envisions revolutionizing the tea ecosystem of Darjeeling—an iconic region known for its world-class teas and fragile Himalayan ecology—by integrating cutting-edge technologies, sustainable agricultural practices, and carbon-neutral models to create a greener, smarter, and more equitable future.
                    </p>
                </div>
                
                <!-- Right: "Super Stylish" 3D Image Collage -->
                <div class="image-collage-container relative h-96 lg:h-[500px]" style="perspective: 1000px;">
                    <!-- Image 1 (Back) -->
                    <img src="https://images.unsplash.com/photo-1668521085734-2f80758e0369?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8dGVhJTIwbGVhZnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                         alt="Tea Leaf"
                         class="gsap-image-1 absolute w-3/5 h-3/5 rounded-2xl shadow-2xl object-cover"
                         style="top: 0; left: 0;">
                    
                    <!-- Image 2 (Front) -->
                    <img src="https://plus.unsplash.com/premium_photo-1683121713210-97667d2e83c8?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8VGVjaG5vbG9neSUyMENpcmN1aXQlMjBCb2FyZHxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                         alt="Technology Circuit Board"
                         class="gsap-image-2 absolute w-3/5 h-3/5 rounded-2xl shadow-2xl object-cover border-4 border-white"
                         style="bottom: 0; right: 0;">
                </div>
            </div>
        </section>

        <!-- 
          SECTION 3: THE TECHNOLOGY
          "Unique Design": "Super sexy" Bento Grid
          "Lots of GSAP": Staggered card animation
          "Lots of Icons": Yes
        -->
        <section class="tech-grid-section py-24 sm:py-32 bg-accent-light">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <!-- Header -->
                <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
                    <h2 class="text-4xl font-bold tracking-tight text-forest-deep sm:text-5xl">At its Core: The Technology</h2>
                    <p class="mt-6 text-lg leading-8 text-gray-700">
                        Project Green Darjeeling combines AI-powered environmental analytics, drone and satellite imaging, IoT-based soil monitoring, and data-driven carbon mapping to measure and improve soil fertility, water retention, and overall biodiversity within tea estates.
                    </p>
                </div>
                
                <!-- The "Super Stylish" Bento Grid -->
                <div class="mt-20 grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Card 1 -->
                    <div class="tech-card bg-white p-8 rounded-2xl shadow-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                        <svg class="h-12 w-12 text-accent-bright" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                        <h3 class="mt-6 text-2xl font-bold text-forest-deep">AI & Analytics</h3>
                        <p class="mt-2 text-gray-700">AI-powered analytics and data-driven carbon mapping.</p>
                    </div>
                    <!-- Card 2 -->
                    <div class="tech-card bg-white p-8 rounded-2xl shadow-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                        <svg class="h-12 w-12 text-accent-bright" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.685-7.168A9.004 9.004 0 0012 3.001c-4.97 0-9 4.03-9 9 0 4.606 3.447 8.368 7.912 8.949z" /><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9.75h7.5v7.5h-7.5z" /></svg>
                        <h3 class="mt-6 text-2xl font-bold text-forest-deep">Imaging & IoT</h3>
                        <p class="mt-2 text-gray-700">Drone/satellite imaging and IoT-based soil monitoring.</p>
                    </div>
                    <!-- Card 3 -->
                    <div class="tech-card bg-white p-8 rounded-2xl shadow-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                        <svg class="h-12 w-12 text-accent-bright" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <h3 class="mt-6 text-2xl font-bold text-forest-deep">ESG Frameworks</h3>
                        <p class="mt-2 text-gray-700">Helping growers transition to climate-smart farming.</p>
                    </div>
                    <!-- Card 4 -->
                    <div class="tech-card bg-white p-8 rounded-2xl shadow-xl transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                        <svg class="h-12 w-12 text-accent-bright" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6V4.5m0 0v1.5A2.25 2.25 0 015.25 8.25h13.5A2.25 2.25 0 0121 6v-1.5m0 0V6A2.25 2.25 0 0018.75 8.25h-13.5A2.25 2.25 0 003 6v-1.5m15-3l-3-3m0 0l-3 3m3-3v11.25" /></svg>
                        <h3 class="mt-6 text-2xl font-bold text-forest-deep">Carbon Credits</h3>
                        <p class="mt-2 text-gray-700">Attracting global green investments for growers.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- 
          SECTION 4: COMMUNITY
          "Unique Design": Overlapping image collage, text on right
          "Lots of GSAP": "Smooth" parallax on images
        -->
        <section class="community-section py-24 sm:py-32 bg-white">
            <div class="mx-auto max-w-7xl px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <!-- Left: Overlapping Image Collage -->
                <div class="community-image-container relative h-96 lg:h-[500px]">
                    <img src="https://images.unsplash.com/photo-1758798469179-dea5d63257ba?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8Q29tbXVuaXR5JTIwdHJhaW5pbmd8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" 
                         alt="Community training"
                         class="gsap-comm-image-1 absolute top-0 left-0 w-3/4 h-3/4 object-cover rounded-2xl shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1602020277972-99978250c8bd?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8dGVhJTIwZ2FyZGVufGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" 
                         alt="Darjeeling farmer"
                         class="gsap-comm-image-2 absolute bottom-0 right-0 w-3/4 h-3/4 object-cover rounded-2xl shadow-2xl border-4 border-white">
                </div>
                
                <!-- Right: Text Content -->
                <div class="community-text-container">
                    <h2 class="gsap-line text-4xl font-bold tracking-tight text-forest-deep sm:text-5xl">Empowering Local Communities</h2>
                    <p class="gsap-line mt-6 text-lg leading-8 text-gray-700">
                        The project also focuses on empowering local communities—introducing green skill development, sustainable employment programs, and eco-tourism opportunities that align economic growth with environmental responsibility.
                    </p>
                    <p class="gsap-line mt-4 text-lg leading-8 text-gray-700">
                        By fostering collaboration between tea estate owners, research institutions, government agencies, and technology partners, Project Green Darjeeling aims to position the region as a global benchmark for carbon-resilient agriculture and ethical supply chains.
                    </p>
                </div>

            </div>
        </section>
        
        <!-- 
          SECTION 5: FINAL VISION
          "Unique Design": "Super sexy" full-width dark section
          "Lots of GSAP": Word-by-word animation
        -->
        <section class="vision-section py-32 sm:py-48 bg-forest-green">
            <div class="mx-auto max-w-4xl px-6 lg:px-8 text-center">
                <h3 class="text-3xl font-bold text-white sm:text-5xl" id="vision-text">
                    "Driven by the vision of Rlab.club, the project reflects a broader commitment to Innovation for Planet and People."
                </h3>
                <p class="mt-8 text-lg text-green-100">
                    Through Project Green Darjeeling, Rlabb Innovation Limited reaffirms its belief that true progress lies in harmony between technology and nature.
                </p>
            </div>
        </section>

    </main>

   <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Register GSAP plugins
            gsap.registerPlugin(ScrollTrigger);

            // --- 1. HERO ANIMATION (FROM ORIGINAL FILE) ---
            // This is the code you had, to keep the hero the same.
            const heroTimeline = gsap.timeline({
                scrollTrigger: {
                    trigger: ".hero-section",
                    start: "top top",
                    end: "+=150%",
                    scrub: 1,
                    pin: true,
                }
            });
            heroTimeline.to(".hero-image", { scale: 1.8, ease: "none" }, 0);
            heroTimeline.to(".hero-text", { opacity: 0, scale: 0.8, ease: "none" }, 0);
            

            // --- 2. "SUPER SEXY" GSAP ANIMATIONS FOR NEW SECTIONS ---

            // --- Section 2: Core Mission Text & 3D Images ---
            const coreMissionTL = gsap.timeline({
                scrollTrigger: {
                    trigger: ".core-mission-section",
                    start: "top 70%",
                    toggleActions: "play none none none"
                }
            });
            coreMissionTL.from(".core-mission-section .gsap-line", {
                opacity: 0,
                y: 50,
                duration: 1,
                ease: "power3.out",
                stagger: 0.2
            });
            // "Super Stylish" 3D/Parallax image effect
            coreMissionTL.from(".core-mission-section .gsap-image-1", {
                opacity: 0,
                scale: 0.8,
                x: -50,
                rotateY: 45, // 3D effect
                duration: 1.2,
                ease: "power3.out"
            }, "-=0.8"); // Overlap animation
            coreMissionTL.from(".core-mission-section .gsap-image-2", {
                opacity: 0,
                scale: 0.8,
                x: 50,
                rotateY: -45, // 3D effect
                duration: 1.2,
                ease: "power3.out"
            }, "-=1.0"); // Overlap animation

            // --- Section 3: Technology Bento Grid (Staggered Cards) ---
            gsap.from(".tech-card", {
                opacity: 0,
                scale: 0.9,
                y: 50,
                duration: 0.8,
                ease: "power3.out",
                stagger: 0.2, // "Lots of GSAP" - animates one by one
                scrollTrigger: {
                    trigger: ".tech-grid-section",
                    start: "top 75%",
                    toggleActions: "play none none none"
                }
            });

            // --- Section 4: Community Section Parallax ---
            // "Smooth" parallax on the images
            gsap.to(".gsap-comm-image-1", {
                yPercent: -15, // Move up
                ease: "none",
                scrollTrigger: {
                    trigger: ".community-section",
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                }
            });
            gsap.to(".gsap-comm-image-2", {
                yPercent: 15, // Move down
                ease: "none",
                scrollTrigger: {
                    trigger: ".community-section",
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                }
            });
            // Text fade-in
            gsap.from(".community-text-container .gsap-line", {
                opacity: 0,
                y: 50,
                duration: 1,
                ease: "power3.out",
                stagger: 0.2,
                scrollTrigger: {
                    trigger: ".community-text-container",
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

            // --- Section 5: "Super Sexy" Word-by-Word Animation ---
            const visionText = document.getElementById("vision-text");
            // Split the text into words
            const words = visionText.innerText.split(' ');
            visionText.innerHTML = words.map(word => `<span>${word} </span>`).join('');
            
            gsap.from(visionText.querySelectorAll("span"), {
                opacity: 0.1, // Start slightly visible for a "ghosting" effect
                y: 10,
                duration: 0.5,
                ease: "power3.out",
                stagger: 0.1, // Animate word by word
                scrollTrigger: {
                    trigger: ".vision-section",
                    start: "top 75%",
                    toggleActions: "play none none none"
                }
            });

            // --- Navbar Scroll Effect ---
            // This is the code from your navbar.php file, moved here
            // to ensure it works on this page
            const mainNavbar = document.getElementById('main-navbar');
            const topbar = document.getElementById('top-bar');
            const brandName = document.getElementById('brand-name');
            const navLinks = document.querySelectorAll('.nav-link');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            
            if (mainNavbar) { // Check if navbar exists
                const handleScroll = () => {
                    const scrollPosition = window.scrollY;
                    const topbarHeight = topbar ? topbar.offsetHeight : 0;

                    if (scrollPosition > topbarHeight) {
                        mainNavbar.classList.add('bg-white/95', 'backdrop-blur-sm', 'shadow-lg');
                        mainNavbar.classList.remove('bg-transparent');
                        
                        brandName.classList.add('text-gray-900');
                        brandName.classList.remove('text-white');
                        
                        mobileMenuBtn.classList.add('text-gray-900');
                        mobileMenuBtn.classList.remove('text-white');

                        navLinks.forEach(link => {
                            link.classList.add('text-gray-900', 'hover:text-green-700');
                            link.classList.remove('text-white', 'hover:text-green-200');
                        });
                        
                    } else {
                        mainNavbar.classList.remove('bg-white/95', 'backdrop-blur-sm', 'shadow-lg');
                        mainNavbar.classList.add('bg-transparent');
                        
                        brandName.classList.add('text-white');
                        brandName.classList.remove('text-gray-900');
                        
                        mobileMenuBtn.classList.add('text-white');
                        mobileMenuBtn.classList.remove('text-gray-900');

                        navLinks.forEach(link => {
                            link.classList.add('text-white', 'hover:text-green-200');
                            link.classList.remove('text-gray-900', 'hover:text-green-700');
                        });
                    }
                };
                window.addEventListener('scroll', handleScroll);
            }

            // --- Mobile Menu Toggle ---
            const mobileMenuToggle = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuToggle && mobileMenu) {
                mobileMenuToggle.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                });
            }

        });
    </script>
</body>
</html>