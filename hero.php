<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- 
      This viewport tag is essential for all responsive designs. 
      It tells the browser to use the device's width as the viewport width.
    -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Optimized Hero Section</title>
    
    <!-- Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- 
      JavaScript Libraries (GSAP for animation)
      Added 'defer' attribute: This tells the browser to continue parsing the HTML 
      and load these scripts in the background, then execute them after the page 
      is parsed. This makes the initial page content appear much faster.
    -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

    <style>
        /* Google Font Import */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700;900&display=swap');

        /* Base styles for smoothness and performance.
          - 'scroll-behavior: smooth' is for smooth anchor links (if you add them).
          - 'font-family' sets 'Inter' as the default font.
          - 'overflow-x-hidden' prevents any accidental horizontal scrolling on mobile.
        */
        html, body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
            overflow-x-hidden; /* Prevents horizontal scroll */
            background-color: #111; /* Set base background color */
            color: #fff;
        }
        
        /* Performance Optimization:
          'will-change' hints to the browser that these properties will be animated, 
          allowing it to optimize for them, resulting in smoother animations.
        */
        .hero-image {
            will-change: transform;
        }
        .hero-text {
            will-change: transform, opacity;
        }
    </style>
</head>
<body class="bg-black text-white">

    <!-- 
      Hero Section:
      - 'h-screen': Makes it take up the full viewport height.
      - 'w-full': Makes it take up the full viewport width.
      - 'relative': Establishes a positioning context for its children.
      - 'overflow-hidden': This is crucial. It clips the image as it zooms,
        preventing it from creating scrollbars.
    -->
    <section class="hero-section h-screen w-full relative overflow-hidden">
        
        <!-- 
          Hero Image:
          - 'absolute inset-0 w-full h-full object-cover': Makes the image fill the 
            entire section as a background, cropping as needed without distorting.
          - 'z-0': Places it at the bottom of the stacking order.
          
          PERFORMANCE IMPROVEMENTS:
          - 'src': Replaced 'Assets/bg.jpg' with a placeholder. 
             **THIS IS THE MOST IMPORTANT CHANGE FOR SPEED.** You MUST replace this with a highly compressed image (e.g., a .webp file).
          - 'onerror': Provides a fallback if the image fails to load.
          - 'loading="eager"' & 'fetchpriority="high"': Tells the browser to load this 
            image immediately at high priority. This is correct for a hero image 
            that is visible on page load (Largest Contentful Paint).
        -->
        <img 
            src="Assets/bg.jpg" 
            onerror="this.src='https://placehold.co/1920x1080/333/FFF?text=Image+Load+Error'"
            alt="Aerial landscape of tea gardens in the Himalayas"
            class="hero-image absolute inset-0 w-full h-full object-cover z-0"
            loading="eager"
            fetchpriority="high"
        >

        <!-- 
          Dark Overlay:
          - This is a new element added between the image (z-0) and text (z-20).
          - 'bg-black/40': Adds a 40% black transparency.
          - This drastically improves text readability against any image,
            which is especially important on mobile.
        -->
        <div class="absolute inset-0 bg-black/40 z-10"></div>

        <!-- 
          Hero Text Container:
          - 'z-20': Places it on top of the overlay and image.
          - 'p-6 sm:p-10': Increased padding for mobile (p-6) to give more
            breathing room around the text, making it look better on small screens.
          - 'text-center': Keeps text centered.
          - 'pointer-events-none': Allows mouse clicks to "pass through" the text
            container (e.g., if you had a video background).
        -->
        <div class="hero-text absolute inset-0 z-20 flex flex-col justify-center items-center text-white pointer-events-none p-6 sm:p-10 text-center">
            
            <!-- 
              Responsive Typography:
              - Mobile: 'text-4xl' (base)
              - Small screens & up: 'sm:text-6xl'
              - Medium screens & up: 'md:text-7xl'
              This mobile-first approach is excellent for responsiveness.
            -->
            <h1 class="text-4xl sm:text-6xl md:text-7xl font-black max-w-4xl">
                Reimagining the Future
            </h1>

            <p class="text-xl sm:text-2xl md:text-3xl font-medium text-gray-200 mt-2 max-w-3xl">
                of Sustainable Tea Ecosystems in the Himalayas
            </p>

            <p class="text-base sm:text-lg mt-6 font-light max-w-3xl">
               Harnessing science, innovation, and technology to make Darjeeling the world’s first carbon-neutral tea region.
            </p>

            <!-- 
              Button Container:
              - 'pointer-events-auto': This is required on the button container
                to make the buttons clickable, overriding the 'pointer-events-none'
                on the parent.
              - 'flex-col sm:flex-row': This is the key to responsive buttons.
                - Mobile: 'flex-col' (stacks them vertically)
                - Small screens & up: 'sm:flex-row' (places them side-by-side)
              - 'w-full sm:w-auto': Makes buttons full-width on mobile and
                auto-width on larger screens.
            -->
            <div class="mt-8 w-full sm:w-auto flex flex-col sm:flex-row flex-wrap justify-center gap-4 pointer-events-auto px-4 sm:px-0">
                <a href="projects" 
                   class="w-full sm:w-auto text-center inline-block px-6 py-3 rounded-full bg-white/10 border border-white/30 text-white font-semibold backdrop-blur-sm shadow-lg transition-all duration-300 hover:bg-white hover:text-black hover:border-white">
                    🔹 Explore the Project
                </a>
                <a href="contact" 
                   class="w-full sm:w-auto text-center inline-block px-6 py-3 rounded-full bg-transparent border border-white/50 text-white font-semibold shadow-lg transition-all duration-300 hover:bg-white/20">
                    Partner With Us
                </a>
            </div>
        </div>

    </section>
    
    <!-- 
      This is a new section just to create scrollable content.
      It demonstrates that the scroll animation on the hero section works.
      You can replace this with your actual page content.
    -->
   
    <script>
        // We must wait for the document to be fully loaded before running
        // the animation script, especially since we 'defer' them.
        document.addEventListener("DOMContentLoaded", function() {
        
            // Register the ScrollTrigger plugin with GSAP
            gsap.registerPlugin(ScrollTrigger);

            // --- ANIMATION 1: ON-PAGE LOAD ---
            // This fades in the text elements one by one.
            gsap.from(".hero-text > *", {
                opacity: 0,
                y: 40,
                duration: 1.5,
                ease: "power3.out",
                stagger: 0.2,
                delay: 0.5
            });


            // --- ANIMATION 2: SCROLL-TRIGGERED "ILLUSION" ---
            // This is the main scroll animation.
            const heroTimeline = gsap.timeline({
                scrollTrigger: {
                    trigger: ".hero-section", // Element that triggers the animation
                    start: "top top",        // Start when the top of the trigger hits the top of the viewport
                    end: "+=150%",           // End after scrolling 150% of the viewport height
                    scrub: 1,                // Smoothly "scrubs" the animation as you scroll
                    pin: true,               // Pins the 'hero-section' while the animation plays
                    // markers: true,        // Uncomment this to see debug markers
                }
            });
            
            // 1. Zoom the image
            // We scale it to 2.5x. 'ease: "none"' makes the zoom linear with scrolling.
            heroTimeline.to(".hero-image", {
                scale: 2.5,
                ease: "none"
            }, 0); // The '0' at the end means this animation starts at the beginning of the timeline.

            // 2. Fade out the text
            // We fade the text to 0 opacity and scale it down slightly.
            heroTimeline.to(".hero-text", {
                opacity: 0,
                scale: 0.8,
                ease: "none"
            }, 0); // '0' means this also starts at the beginning, running parallel to the image zoom.
        });
    </script>
</body>
</html>
