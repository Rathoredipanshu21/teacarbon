<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Vision & Mission</title>
    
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

    <section class="home-vision-mission-container overflow-hidden">
        <div class="mx-auto max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                
                <div class="vision-panel relative flex flex-col justify-center p-12 lg:p-16 min-h-[70vh] lg:min-h-screen">
                    <img 
                        src="https://media.istockphoto.com/id/2222831805/photo/green-tea-tree-leaves-field-plant-in-camellia-sinensis-organic-farm-close-up-tree-tea.webp?a=1&b=1&s=612x612&w=0&k=20&c=WXTHH7J6h4LFSd-ALP0uyKqnCM5Aj0BMXtnWpKDAKL4=" 
                        alt="Darjeeling tea fields" 
                        class="absolute inset-0 w-full h-full object-cover">
                    
                    <div class="absolute inset-0 bg-black/60"></div>

                    <div class="relative z-10">
                        <p class="text-base font-semibold leading-7 text-green-400 vision-subtitle">
                            Our Vision
                        </p>
                        <h2 class="mt-4 text-4xl font-black text-white sm:text-5xl vision-title">
                            A Climate-Positive Ecosystem
                        </h2>
                        <p class="mt-6 text-lg leading-8 text-gray-200 vision-text">
                            To make Darjeeling a carbon-resilient, innovation-driven, and climate-positive ecosystem, balancing tradition with modern sustainability practices.
                        </loc>
                        
                        <div class="mt-10 vision-button">
                            <a href="#" 
                               class="inline-block rounded-md bg-green-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:bg-green-500 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transform hover:-translate-y-0.5">
                                Read More About Our Strategy &rarr;
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="mission-panel bg-white flex flex-col justify-center p-12 lg:p-16 min-h-[70vh] lg:min-h-screen">
                    <h3 class="text-4xl font-bold text-gray-900 mission-title">
                        Our Mission
                    </h3>
                    
                    <ul role="list" class="mt-12 space-y-10 mission-list">
                        
                        <li class="mission-list-item flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-9 w-9 text-green-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                  <path fill-rule="evenodd" d="M14.615 1.595a.75.75 0 01.359.852L12.982 9.75h7.268a.75.75 0 01.548 1.262l-10.5 11.25a.75.75 0 01-1.272-.71l1.992-7.302H3.75a.75.75 0 01-.548-1.262l10.5-11.25a.75.75 0 01.913-.143zM11.64 3.75L5.16 10.5h3.94a.75.75 0 01.712.513l-1.992 7.302L17.34 13.5H13.4a.75.75 0 01-.712-.513l1.992-7.302z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-lg font-medium leading-7 text-gray-800">
                                    Implement AI and drone-based carbon monitoring systems across tea estates.
                                </p>
                            </div>
                        </li>

                        <li class="mission-list-item flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-9 w-9 text-green-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                  <path fill-rule="evenodd" d="M11.47 2.47a.75.75 0 011.06 0l4.5 4.5a.75.75 0 01-1.06 1.06l-3.22-3.22V16.5a.75.75 0 01-1.5 0V4.81L8.03 8.03a.75.75 0 01-1.06-1.06l4.5-4.5zM3 15.75a.75.75 0 01.75.75v2.25a.75.75 0 011.5 0v-2.25A2.25 2.25 0 017.5 14.25h9A2.25 2.25 0 0118.75 16.5v2.25a.75.75 0 01-1.5 0v-2.25a.75.75 0 00-.75-.75h-9a.75.75 0 00-.75.75v2.25a.75.75 0 01-1.5 0v-2.25A.75.75 0 013 15.75z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-lg font-medium leading-7 text-gray-800">
                                    Promote regenerative agriculture and sustainable soil management.
                                </p>
                            </div>
                        </li>
                        
                        <li class="mission-list-item flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-9 w-9 text-green-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                  <path d="M10.5 4.5a.75.75 0 00-1.5 0v.001c.001.03.003.059.005.088a18.6 18.6 0 00-2.98 1.455.75.75 0 00-.42.848l.143.43a.75.75 0 00.848.42 17.101 17.101 0 012.342-1.156.75.75 0 00.171-.073V4.5zM13.5 4.5a.75.75 0 00-1.5 0v.001c.001.03.003.059.005.088a18.6 18.6 0 002.98 1.455.75.75 0 00.848-.42l.143-.43a.75.75 0 00-.42-.848A17.101 17.101 0 0114.1 6.182a.75.75 0 00.171-.073V4.5z" />
                                  <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h6a.75.75 0 000-1.5h-5.25V6z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-lg font-medium leading-7 text-gray-800">
                                    Develop a digital ESG platform to track environmental progress.
                                </p>
                            </div>
                        </li>
                        
                        <li class="mission-list-item flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-9 w-9 text-green-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                  <path d="M11.25 11.25l-3 3V18h3.75l3-3L11.25 11.25z" />
                                  <path fill-rule="evenodd" d="M3 3a1.5 1.5 0 00-1.5 1.5v15A1.5 1.5 0 003 21h18a1.5 1.5 0 001.5-1.5v-15A1.5 1.5 0 0021 3H3zM6.75 19.5a.75.75 0 01-.75-.75V15a.75.75 0 01.75-.75h10.5a.75.75 0 01.75.75v3.75a.75.75 0 01-.75.75H6.75zM19.5 4.5a.75.75 0 01.75.75v6a.75.75 0 01-1.5 0V5.25a.75.75 0 01-.75-.75h-15a.75.75 0 01-.75.75V10.5a.75.75 0 01-1.5 0V5.25A.75.75 0 014.5 4.5h15z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-lg font-medium leading-7 text-gray-800">
                                    Enable carbon credit generation and monetization for local stakeholders.
                                </p>
                            </div>
                        </li>

                    </ul>
                </div>

            </div>
        </div>
    </section>
    <script>
        // Register GSAP plugins
        gsap.registerPlugin(ScrollTrigger);

        // Wait for the document to be ready
        document.addEventListener("DOMContentLoaded", function() {

            // --- ANIMATION FOR THE LEFT (VISION) PANEL ---
            // Select all content elements inside the vision panel
            const visionContent = [
                ".home-vision-mission-container .vision-subtitle",
                ".home-vision-mission-container .vision-title",
                ".home-vision-mission-container .vision-text",
                ".home-vision-mission-container .vision-button"
            ];

            gsap.from(visionContent, {
                opacity: 0,
                x: -50, // Slide in from the left
                duration: 1,
                ease: "power3.out",
                stagger: 0.2, // Animate one by one
                scrollTrigger: {
                    trigger: ".home-vision-mission-container .vision-panel",
                    start: "top 70%", // Start when 70% in view
                    toggleActions: "play none none none"
                }
            });

            // --- ANIMATION FOR THE RIGHT (MISSION) PANEL ---
            
            // 1. Animate the "Our Mission" title
            gsap.from(".home-vision-mission-container .mission-title", {
                opacity: 0,
                y: 50, // Slide up from the bottom
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: ".home-vision-mission-container .mission-panel",
                    start: "top 75%",
                    toggleActions: "play none none none"
                }
            });

            // 2. Animate the mission list items, one by one
            gsap.from(".home-vision-mission-container .mission-list-item", {
                opacity: 0,
                x: 50, // Slide in from the right
                duration: 0.8,
                ease: "power3.out",
                stagger: 0.3, // 0.3s delay between each item
                scrollTrigger: {
                    trigger: ".home-vision-mission-container .mission-list",
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

        });
    </script>

</body>
</html>