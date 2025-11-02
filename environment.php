<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impact Section</title>
    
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
            background-color: #000;
        }
    </style>
</head>
<body class="bg-black">

    <section class="home-impact-counter-container bg-black text-white py-24 sm:py-32 overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            
            <div class="impact-header max-w-4xl mx-auto text-center">
                <h2 class="text-4xl font-black text-white sm:text-5xl">
                    Building a Green Economy for the People of Darjeeling
                </h2>
                <p class="mt-6 text-xl font-bold text-gray-300">
                    Impact Goals (2025–2030):
                </p>
            </div>

            <div class="mt-20 grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-20">
                
                <div class="impact-stat text-center">
                    <svg class="h-12 w-12 text-green-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                    </svg>
                    <p class="mt-4 text-6xl lg:text-7xl font-black text-green-400" data-value="40">
                        <span class="counter-value">0</span>%
                    </p>
                    <p class="mt-3 text-lg text-gray-300 leading-relaxed">
                        Reduce CO₂ emissions across tea estates.
                    </p>
                </div>
                
                <div class="impact-stat text-center">
                    <svg class="h-12 w-12 text-green-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6V4.5m0 0v1.5A2.25 2.25 0 015.25 8.25h13.5A2.25 2.25 0 0121 6v-1.5m0 0V6A2.25 2.25 0 0018.75 8.25h-13.5A2.25 2.25 0 003 6v-1.5m15-3l-3-3m0 0l-3 3m3-3v11.25M3 12.75l3 3m0 0l3-3m-3 3v-11.25" />
                    </svg>
                    <p class="mt-4 text-6xl lg:text-7xl font-black text-green-400" data-value="1000000">
                        <span class="counter-value">0</span>+
                    </p>
                    <p class="mt-3 text-lg text-gray-300 leading-relaxed">
                        Generate verified carbon credits.
                    </p>
                </div>
                
                <div class="impact-stat text-center">
                    <svg class="h-12 w-12 text-green-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                    </svg>
                    <p class="mt-4 text-6xl lg:text-7xl font-black text-green-400" data-value="100">
                        <span class="counter-value">0</span>+
                    </p>
                    <p class="mt-3 text-lg text-gray-300 leading-relaxed">
                        Digitize tea gardens with real-time sustainability analytics.
                    </p>
                </div>
                
                <div class="impact-stat text-center">
                     <svg class="h-12 w-12 text-green-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.003c0 1.113.285 2.16.786 3.07M15 19.128c.331.18.68.324 1.05.438C16.482 19.98 17.21 20 18 20c.79 0 1.518-.02 2.267-.062a4.125 4.125 0 00-7.533-2.493M3.375 19.128c.331.18.68.324 1.05.438C4.882 19.98 5.61 20 6.4 20c.79 0 1.518-.02 2.267-.062a4.125 4.125 0 00-7.533-2.493M3.375 19.128v-.003c0-1.113.285-2.16.786-3.07M3.375 19.128v.003c0 1.113.285 2.16-.786 3.07M3.375 19.128c-.331.18-.68.324-1.05.438C1.918 19.98 1.19 20 0.4 20c-.79 0-1.518-.02-2.267-.062a4.125 4.125 0 007.533 2.493" />
                    </svg>
                    <p class="mt-4 text-6xl lg:text-7xl font-black text-green-400" data-value="10000">
                        <span class="counter-value">0</span>+
                    </p>
                    <p class="mt-3 text-lg text-gray-300 leading-relaxed">
                        Train farmers in regenerative practices.
                    </p>
                </div>

            </div>

            <div class="mt-24">
                <div class="impact-stat-wide text-center max-w-3xl mx-auto">
                    <svg class="h-16 w-16 text-green-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 01-1.161.886l-.143.048a1.107 1.107 0 00-.57 1.664l.369.554a.75.75 0 01.11.85l-.28.42a.75.75 0 01-.882.316l-.316-.105a.75.75 0 00-.914.875l.414 1.243a.75.75 0 01-.665.925l-.29.03a.75.75 0 01-.735-.503l-.39-1.17a.75.75 0 00-.976-.518l-.29.15a.75.75 0 01-.882-.316l-.28-.42a.75.75 0 01.11-.85l.369-.554a1.107 1.107 0 00-.57-1.664l-.143-.048a2.25 2.25 0 01-1.161-.886l-.51-.766a.75.75 0 01.216-1.49l1.068-.89a.75.75 0 00.405-.864v-.568a.75.75 0 01.75-.75h.5c.334 0 .65.148.864.405l.89 1.068a.75.75 0 001.49-.216l-.766-.51a2.25 2.25 0 01-.886-1.161l-.048-.143a1.107 1.107 0 00-1.664-.57l-.554.369a.75.75 0 01-.85.11l-.42-.28a.75.75 0 01-.316-.882l.105-.316a.75.75 0 00-.875-.914l-1.243.414a.75.75 0 01-.925-.665l-.03-.29a.75.75 0 01.503-.735l1.17-.39a.75.75 0 00.518-.976l-.15-.29a.75.75 0 01.316-.882l.42-.28a.75.75 0 01.85.11l.554.369a1.107 1.107 0 001.664-.57l.048-.143a2.25 2.25 0 01.886-1.161l.766-.51a.75.75 0 011.49.216l-.89 1.068a.75.75 0 00.405.864v.568a.75.75 0 00.75.75h.5a.75.75 0 00.75-.75z" />
                    </svg>
                    <p class="mt-8 text-2xl lg:text-3xl font-bold text-white">
                        Create a replicable “Green Estate” model for other regions worldwide.
                    </p>
                </div>
            </div>


            <div class="mt-24 text-center impact-cta">
                <a href="#" 
                   class="inline-block rounded-md bg-green-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:bg-green-500 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transform hover:-translate-y-0.5">
                    View Impact Reports &rarr;
                </a>
            </div>

        </div>
    </section>
    <script>
        // Register GSAP plugins
        gsap.registerPlugin(ScrollTrigger);

        // Wait for the document to be ready
        document.addEventListener("DOMContentLoaded", function() {

            const container = ".home-impact-counter-container";

            // --- ANIMATION 1: Section Header ---
            gsap.from(`${container} .impact-header > *`, {
                opacity: 0,
                y: 50, // Slide up
                duration: 1,
                ease: "power3.out",
                stagger: 0.2, // Animate h2, then p
                scrollTrigger: {
                    trigger: `${container} .impact-header`,
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

            // --- ANIMATION 2: The "Counter" Animation (The "Super Stylish" part) ---
            
            // We select all the stats blocks
            const statElements = gsap.utils.toArray(`${container} .impact-stat`);
            
            statElements.forEach(stat => {
                const counter = stat.querySelector('.counter-value');
                
                // --- THIS IS THE FIX ---
                // Original (Buggy): const finalValue = parseInt(stat.parentElement.getAttribute('data-value'), 10);
                // Corrected: We get the 'data-value' from the counter's parent <p> tag, not the stat's parent <div>.
                const finalValue = parseInt(counter.parentElement.getAttribute('data-value'), 10);
                
                // Create a simple object to animate
                let counterProxy = { value: 0 };
                
                gsap.to(counterProxy, {
                    value: finalValue,
                    duration: 3, // 3 seconds to count up
                    ease: "power2.out", // Smooth easing
                    // This function runs on every "tick" of the animation
                    onUpdate: () => {
                        // Format the number with commas (for 1,000,000 and 10,000)
                        counter.textContent = Math.round(counterProxy.value).toLocaleString('en-US');
                    },
                    scrollTrigger: {
                        trigger: stat,
                        start: "top 85%", // Start when the stat is 85% from the top
                        toggleActions: "play none none none" // Play once, don't reverse
                    }
                });
            });

            // --- ANIMATION 3: The Wide Bottom Goal ---
            gsap.from(`${container} .impact-stat-wide`, {
                opacity: 0,
                y: 60, // Slide up
                scale: 0.95,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: `${container} .impact-stat-wide`,
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            });

            // --- ANIMATION 4: CTA Button ---
            gsap.from(`${container} .impact-cta`, {
                opacity: 0,
                scale: 0.8,
                duration: 1,
                ease: "back.out(1.7)",
                scrollTrigger: {
                    trigger: `${container} .impact-cta`,
                    start: "top 90%",
                    toggleActions: "play none none none"
                }
            });

        });
    </script>

</body>
</html>