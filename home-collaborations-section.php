<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Collaborations Section</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* Apply the stylish font to the whole page */
        body {
            font-family: 'Inter', sans-serif;
            /* This is critical for the marquee to hide the overflow */
            overflow-x: hidden;
        }

        /* This is the container for the "ticker" */
        .ticker-wrap {
            width: 100%;
            overflow: hidden; /* Hides the content that's off-screen */
        }

        /* This is the track that moves. 
          We use 'flex' and 'will-change' for performance.
        */
        .ticker-track {
            display: flex;
            gap: 1.5rem; /* space-x-6 */
            width: max-content; /* Makes the track as wide as its content */
            will-change: transform; /* Helps the browser optimize the animation */
        }

        /* Each item in the scrolling list */
        .ticker-item {
            flex-shrink: 0; /* Prevents items from squishing */
            padding: 1.5rem 2.5rem; /* py-6 px-10 */
            background-color: #ffffff; /* bg-white (This now POPS) */
            border-radius: 9999px; /* rounded-full */
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1); /* shadow-md */
            border: 1px solid #e5e7eb; /* border-gray-200 */
        }
    </style>
</head>
<body class="bg-white">

    <section class="home-collab-container bg-green-50 py-24 sm:py-32 overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            
            <div class="collab-header max-w-3xl mx-auto text-center">
                <h2 class="text-4xl font-black text-green-900 sm:text-5xl">
                    Partnering for a Greener Tomorrow
                </h2>
                <p class="mt-6 text-xl font-medium text-green-800">
                    We work alongside:
                </p>
            </div>

            <div class="ticker-wrap mt-16">
                <div class="ticker-track">
                    <div class="ticker-item"><span class="text-xl font-bold text-green-700">International research institutions and universities.</span></div>
                    <div class="ticker-item"><span class="text-xl font-bold text-gray-800">Tea boards, cooperatives, and plantation owners in India.</span></div>
                    <div class="ticker-item"><span class="text-xl font-bold text-green-700">Climate-tech and ESG investors from Europe, the UK, and Asia.</span></div>
                    <div class="ticker-item"><span class="text-xl font-bold text-gray-800">NGOs and development agencies focused on environmental restoration.</span></div>
                    
                    <div class="ticker-item" aria-hidden="true"><span class="text-xl font-bold text-green-700">International research institutions and universities.</span></div>
                    <div class="ticker-item" aria-hidden="true"><span class="text-xl font-bold text-gray-800">Tea boards, cooperatives, and plantation owners in India.</span></div>
                    <div class="ticker-item" aria-hidden="true"><span class="text-xl font-bold text-green-700">Climate-tech and ESG investors from Europe, the UK, and Asia.</span></div>
                    <div class="ticker-item" aria-hidden="true"><span class="text-xl font-bold text-gray-800">NGOs and development agencies focused on environmental restoration.</span></div>
                </div>
            </div>

            <div class="collab-conclusion max-w-3xl mx-auto text-center mt-20">
                <p class="text-xl leading-8 text-green-800">
                    Together, we are shaping Darjeeling into a living laboratory for sustainable innovation.
                </p>
                <div class="mt-12 collab-cta">
                    <a href="#" 
                       class="inline-block rounded-md bg-green-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:bg-green-700 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transform hover:-translate-y-0.5">
                        Collaborate With Us &rarr;
                    </a>
                </div>
            </div>

        </div>
    </section>
    <script>
        // Register GSAP plugins
        gsap.registerPlugin(ScrollTrigger);

        // Wait for the document to be ready
        document.addEventListener("DOMContentLoaded", function() {

            const container = ".home-collab-container";

            // --- ANIMATION 1: The "Super Stylish" Marquee ---
            
            // This animation starts immediately and loops forever
            // It moves the track 50% to the left (the length of one set of items)
            // 'ease: "none"' is critical for a smooth, constant speed.
            gsap.to(`${container} .ticker-track`, {
                xPercent: -50, // Move left by 50% of its total width
                duration: 40,  // A 40-second loop is smooth and not too fast
                ease: "none",
                repeat: -1     // -1 means infinite loop
            });


            // --- ANIMATION 2: Scroll-Triggered Fade-ins ---

            // Animate the header
            gsap.from(`${container} .collab-header > *`, {
                opacity: 0,
                y: 50,
                duration: 1,
                ease: "power3.out",
                stagger: 0.2,
                scrollTrigger: {
                    trigger: `${container} .collab-header`,
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            });

            // Animate the conclusion text
            gsap.from(`${container} .collab-conclusion > *`, {
                opacity: 0,
                y: 50,
                duration: 1,
                ease: "power3.out",
                stagger: 0.2,
                scrollTrigger: {
                    trigger: `${container} .collab-conclusion`,
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            });

            // Animate the CTA button
            gsap.from(`${container} .collab-cta`, {
                opacity: 0,
                scale: 0.8,
                duration: 1,
                ease: "back.out(1.7)",
                scrollTrigger: {
                    trigger: `${container} .collab-cta`,
                    start: "top 90%",
                    toggleActions: "play none none none"
                }
            });

        });
    </script>

</body>
</html>