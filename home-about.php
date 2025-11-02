<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- This viewport tag is essential for all responsive design -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Project Tea Garden</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- 
      PERFORMANCE FIX: Added 'defer' to both scripts.
      This tells the browser to load them in the background without blocking
      the page from rendering, making the page appear much faster and smoother.
    -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* Apply the stylish font to the whole page */
        body {
            font-family: 'Inter', sans-serif;
            /* This is crucial: prevents horizontal scrollbars from appearing,
               especially during slide-in animations on mobile. */
            overflow-x: hidden;
            background-color: #ffffff; /* Explicitly set white background */
            color: #1f2937; /* Default dark text */
        }

        /* PERFORMANCE HINT:
          'will-change' tells the browser to optimize these elements
          for animation, resulting in a smoother (less "janky") experience.
        */
        .about-text-content > *,
        .objectives-title,
        .objective-item {
            will-change: transform, opacity;
        }
    </style>
</head>
<body class="bg-white">

    <!-- 
      RESPONSIVE PADDING:
      - py-16 (mobile)
      - sm:py-24 (small screens)
      - lg:py-32 (large screens)
      - px-6 (mobile)
      - md:px-10 (tablets and up)
    -->
    <section class="about-section bg-white text-gray-900 py-16 sm:py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-6 md:px-10">
            
            <!-- 
              SUPER RESPONSIVE GRID:
              - 'grid-cols-1' (stacked) on mobile (default)
              - 'md:grid-cols-2' (side-by-side) on tablets and up (768px+)
              This is the key change from 'lg:grid-cols-2' to make it look
              great on all devices, including tablets.
            -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-16 items-start">
                
                <!-- Left Column: Text Content -->
                <div class="about-text-content">
                    <h2 class="text-4xl font-black text-green-800 sm:text-5xl">
                        About Project Green Darjeeling
                    </h2>
                    <p class="mt-8 text-lg text-gray-700 leading-relaxed">
                        Project Green Darjeeling is a pioneering climate-tech
                        mission by Rlabb Innovation Limited (UK) that integrates drone-based analytics,
                        satellite imaging, carbon intelligence, and ESG frameworks to transform
                        Darjeeling’s tea ecosystem into a model of global sustainability.
                    </p>
                    <p class="mt-6 text-lg text-gray-700 leading-relaxed">
                        Our work combines science, data, and community empowerment
                        to restore ecological balance and create measurable climate impact.
                    </p>
                </div>
                
                <!-- Right Column: Objectives List -->
                <!-- 'md:mt-0' removes the mobile margin when side-by-side -->
                <div class="objectives-list-container mt-10 md:mt-0">
                    <h3 class="objectives-title text-3xl font-bold tracking-tight text-gray-900">
                        Key Objectives
                    </h3>
                    
                    <ul role="list" class="mt-8 space-y-8 objectives-list">
                        
                        <li class="objective-item flex items-start">
                            <div class="flex-shrink-0">
                                <!-- Heroicon: Academic Cap -->
                                <svg class="h-8 w-8 text-green-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                  <path fill-rule="evenodd" d="M5.166 2.621v.858c-1.035.148-2.059.33-3.071.543a.75.75 0 00-.58 1.332 46.803 46.803 0 003.428 2.618.75.75 0 00.95-.345c.313-.62.313-1.305 0-1.924a.75.75 0 00-.95-.345 45.303 45.303 0 01-2.61 1.761c.906-.18 1.819-.33 2.738-.451V18a2.25 2.25 0 002.25 2.25h1.5a2.25 2.25 0 002.25-2.25v-1.25a.75.75 0 00-1.5 0v1.25a.75.75 0 01-.75.75h-1.5a.75.75 0 01-.75-.75V3.73c.919.12 1.83.27 2.737.45a.75.75 0 00.95.346c.313.62.313 1.305 0 1.924a.75.75 0 00-.95.345 46.803 46.803 0 003.427-2.618.75.75 0 00-.579-1.332c-1.012-.213-2.036-.395-3.07-.543V2.62a.75.75 0 00-1.5 0v.858a48.29 48.29 0 00-3.166 0v-.858a.75.75 0 00-1.5 0zM12 1.5a.75.75 0 00-.75.75v3.44c-2.27.19-4.48.5-6.61 1.002A.75.75 0 004.5 7.5c0 1.565 1.09 2.871 2.58 3.15a.75.75 0 00.92-.578 39.09 39.09 0 01.7-3.21.75.75 0 00-.26-.82 43.23 43.23 0 01-2.31-1.91c1.9-.4 3.86-.68 5.87-.84V13.5a.75.75 0 001.5 0V4.69c2.01.16 3.97.44 5.87.84a.75.75 0 00-.26.82 39.09 39.09 0 01.7 3.21.75.75 0 00.92.578C18.409 10.37 19.5 9.065 19.5 7.5a.75.75 0 00-1.14-.648c-2.13.503-4.34.813-6.61 1.002V2.25A.75.75 0 0012 1.5z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Achieve carbon neutrality</h4>
                                <p class="mt-1 text-base sm:text-lg text-gray-700">Across Darjeeling tea estates by 2030.</p>
                            </div>
                        </li>

                        <li class="objective-item flex items-start">
                            <div class="flex-shrink-0">
                                <!-- Heroicon: Users -->
                                <svg class="h-8 w-8 text-green-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                  <path d="M4.5 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM14.25 8.625a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM.75 16.125a5.625 5.625 0 015.625-5.625h6a5.625 5.625 0 015.625 5.625v2.25c0 1.15-.46 2.21-1.22 2.98A9.72 9.72 0 0112 22.5c-2.8 0-5.38-.9-7.39-2.47a3.73 3.73 0 01-1.21-2.98v-2.25zM15 16.125a5.625 5.625 0 015.625-5.625h.75a5.625 5.625 0 015.625 5.625v2.25c0 1.15-.46 2.21-1.22 2.98A9.71 9.71 0 0118.75 22.5c-.2 0-.4-.01-.6-.02a.75.75 0 01-.74-.62c-.08-1.03-.42-2.02-.93-2.91a.75.75 0 011.16-.94c.08.14.15.28.22.42a.75.75 0 00.74.52c.26 0 .5-.1.7-.28.1-.09.19-.18.28-.28.28-.3.53-.61.75-.94v-2.25a.75.75 0 00-.75-.75h-.75a.75.75 0 00-.75.75v2.25c0 .02 0 .04-.01.06a.75.75 0 01-1.48-.18v-2.13z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Empower local farmers</h4>
                                <p class="mt-1 text-base sm:text-lg text-gray-700">And tea cooperatives with sustainable tools and training.</p>
                            </div>
                        </li>
                        
                        <li class="objective-item flex items-start">
                            <div class="flex-shrink-0">
                                <!-- Heroicon: Check Badge -->
                                <svg class="h-8 w-8 text-green-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                  <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12c0 1.357-.6 2.573-1.549 3.397a4.49 4.49 0 01-1.307 3.498 4.491 4.491 0 01-3.497 1.307 4.49 4.49 0 01-3.397 1.549 4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.491 4.491 0 013.497-1.307zm7.007 6.387a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Create a verifiable carbon credit</h4>
                                <p class="mt-1 text-base sm:text-lg text-gray-700">Ecosystem for green finance and global trade.</p>
                            </div>
                        </li>

                    </ul>
                </div>

            </div>
        </div>
    </section>

    <script>
        // Wait for the document to be fully loaded before running animations
        // This is crucial because the scripts are 'deferred'
        document.addEventListener("DOMContentLoaded", function() {

            // Register GSAP plugins
            gsap.registerPlugin(ScrollTrigger);

            // --- Animation 1: Animate Left Column (Title & Text) ---
            gsap.from(".about-text-content > *", {
                opacity: 0,
                x: -50,
                duration: 1,
                ease: "power3.out",
                stagger: 0.2,
                scrollTrigger: {
                    trigger: ".about-section",
                    start: "top 70%",
                    toggleActions: "play none none none"
                }
            });

            // --- Animation 2: Animate Right Column Title ---
            // BUG FIX: Corrected the trigger from ".objectDives-list-container"
            // to ".objectives-list-container"
            gsap.from(".objectives-title", {
                opacity: 0,
                y: 50,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: ".objectives-list-container", // Corrected trigger
                    start: "top 75%",
                    toggleActions: "play none none none"
                }
            });

            // --- Animation 3: Animate List Items (Staggered) ---
            gsap.from(".objective-item", {
                opacity: 0,
                x: 50,
                duration: 0.8,
                ease: "power3.out",
                stagger: 0.3,
                scrollTrigger: {
                    trigger: ".objectives-list",
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

        });
    </script>

</body>
</html>
