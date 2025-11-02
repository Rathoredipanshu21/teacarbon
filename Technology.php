<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale-1.0">
    <title>Technology Section</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* Apply the stylish font to the whole page */
        body {
            font-family: 'Inter', sans-serif;
            /* Prevent horizontal scrollbars during animations */
            overflow-x: hidden;
        }
    </style>
</head>
<body class="bg-white">

    <section class="home-tech-container bg-white text-gray-900 py-24 sm:py-32 overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            
            <div class="tech-header max-w-3xl mx-auto text-center">
                <h2 class="text-4xl font-black text-green-800 sm:text-5xl">
                    Smart Climate Solutions for Real-World Impact
                </h2>
                <p class="mt-6 text-lg leading-8 text-gray-700">
                    Powered by Rlabb Innovation’s Research Labs in the UK, our climate-tech framework integrates:
                </p>
            </div>

            <div class="mt-20 grid grid-cols-1 lg:grid-cols-2 gap-x-16 gap-y-16 items-center">
                
                <div class="tech-feature-list space-y-12">

                    <div class="tech-feature-item flex items-start">
                        <div class="flex-shrink-0">
                            <span class="text-4xl" aria-hidden="true">🛰</span>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-900">
                                Satellite & Drone Imaging
                            </h3>
                            <p class="mt-1 text-base text-gray-700 leading-relaxed">
                                Soil, crop, and canopy health mapping.
                            </p>
                        </div>
                    </div>

                    <div class="tech-feature-item flex items-start">
                        <div class="flex-shrink-0">
                            <span class="text-4xl" aria-hidden="true">⚙</span>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-900">
                                AI-Based Carbon Intelligence
                            </h3>
                            <p class="mt-1 text-base text-gray-700 leading-relaxed">
                                Data-driven analysis for carbon capture and emission modeling.
                            </p>
                        </div>
                    </div>

                    <div class="tech-feature-item flex items-start">
                        <div class="flex-shrink-0">
                            <span class="text-4xl" aria-hidden="true">💧</span>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-900">
                                IoT for Sustainable Farming
                            </h3>
                            <p class="mt-1 text-base text-gray-700 leading-relaxed">
                                Smart irrigation and weather-responsive sensors.
                            </p>
                        </div>
                    </div>

                    <div class="tech-feature-item flex items-start">
                        <div class="flex-shrink-0">
                            <span class="text-4xl" aria-hidden="true">🔗</span>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-900">
                                Blockchain Verification
                            </h3>
                            <p class="mt-1 text-base text-gray-700 leading-relaxed">
                                Secure and transparent carbon credit tracking.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="tech-image-container">
                    <img 
                        src="https://images.unsplash.com/photo-1749386636409-fedb3f2c6e30?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Q2xpbWF0ZSUyMHRlY2hub2xvZ3l8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600"
                        alt="Climate technology in action"
                        class="w-full h-auto object-cover rounded-2xl shadow-2xl aspect-[5/4]">
                </div>

            </div>

            <div class="mt-20 text-center tech-cta">
                <a href="#" 
                   class="inline-block rounded-md bg-green-700 px-7 py-3.5 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:bg-green-800 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700 transform hover:-translate-y-0.5">
                    Discover the Technology &rarr;
                </a>
            </div>

        </div>
    </section>
    <script>
        // Register GSAP plugins
        gsap.registerPlugin(ScrollTrigger);

        // Wait for the document to be ready
        document.addEventListener("DOMContentLoaded", function() {

            const container = ".home-tech-container";

            // --- ANIMATION 1: Section Header ---
            // This animates the title and subtitle
            gsap.from(`${container} .tech-header > *`, {
                opacity: 0,
                y: 50, // Slide up
                duration: 1,
                ease: "power3.out",
                stagger: 0.2, // Animate h2, then p
                scrollTrigger: {
                    trigger: `${container} .tech-header`,
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

            // --- ANIMATION 2: Image on the Right ---
            // This slides the image in from the right
            gsap.from(`${container} .tech-image-container`, {
                opacity: 0,
                x: 100, // Slide in from the right
                duration: 1.2,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: `${container} .tech-image-container`,
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

            // --- ANIMATION 3: Feature List on the Left (The "Super Stylish" part) ---
            // This slides each item in from the left, one by one
            gsap.from(`${container} .tech-feature-item`, {
                opacity: 0,
                x: -100, // Slide in from the left
                duration: 1,
                ease: "power3.out",
                stagger: 0.3, // 0.3s delay between each item
                scrollTrigger: {
                    trigger: `${container} .tech-feature-list`,
                    start: "top 75%",
                    toggleActions: "play none none none"
                }
            });

            // --- ANIMATION 4: CTA Button ---
            // This fades and scales the button in
            gsap.from(`${container} .tech-cta`, {
                opacity: 0,
                scale: 0.8,
                duration: 1,
                ease: "back.out(1.7)",
                scrollTrigger: {
                    trigger: `${container} .tech-cta`,
                    start: "top 90%",
                    toggleActions: "play none none none"
                }
            });

        });
    </script>

</body>
</html>