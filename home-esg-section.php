<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carbon Credit & ESG Model</title>
    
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
            /* Prevent horizontal scrollbars during animations */
            overflow-x: hidden;
        }

        /* This is the key for the GSAP animation.
          We animate 'max-height' from 0 to its full 'scrollHeight'.
          'overflow-hidden' clips the content as it animates.
        */
        .accordion-content {
            max-height: 0;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-white"> <section class="home-esg-container bg-white text-gray-900 py-24 sm:py-32 overflow-hidden"> <div class="mx-auto max-w-7xl px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                
                <div class="esg-header lg:sticky lg:top-24">
                    <h2 class="text-4xl font-black text-gray-900 sm:text-5xl"> Turning Sustainability into Financial Opportunity
                    </h2>
                    <p class="mt-6 text-lg leading-8 text-gray-700"> Every estate’s green progress directly contributes to financial returns, global ESG compliance, and environmental leadership.
                    </p>
                    <div class="mt-10 esg-cta">
                        <a href="#" 
                           class="inline-block rounded-md bg-green-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:bg-green-700 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transform hover:-translate-y-0.5"> Join the Carbon Credit Program &rarr;
                        </a>
                    </div>
                </div>

                <div class="accordion-list w-full max-w-2xl lg:ml-auto">
                    
                    <div class="accordion-item border-b border-gray-300"> <h2>
                            <button type="button" class="accordion-header flex w-full items-center justify-between py-6 text-left">
                                <span class="text-xl font-semibold text-gray-900"> Carbon Baseline Assessments
                                </span>
                                <svg class="accordion-icon h-6 w-6 text-green-600 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </h2>
                        <div class="accordion-content">
                            <div class="pb-6">
                                <p class="text-base text-gray-700"> We provide a comprehensive audit of your estate's current carbon footprint, establishing a clear and verifiable starting point.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-b border-gray-300"> <h2>
                            <button type="button" class="accordion-header flex w-full items-center justify-between py-6 text-left">
                                <span class="text-xl font-semibold text-gray-900"> Carbon Reduction Strategies
                                </span>
                                <svg class="accordion-icon h-6 w-6 text-green-600 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </h2>
                        <div class="accordion-content">
                            <div class="pb-6">
                                <p class="text-base text-gray-700"> Our experts work with you to implement actionable strategies, from regenerative agriculture to renewable energy, to actively reduce emissions.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-b border-gray-300"> <h2>
                            <button type="button" class="accordion-header flex w-full items-center justify-between py-6 text-left">
                                <span class="text-xl font-semibold text-gray-900"> Verification and Certification
                                </span>
                                <svg class="accordion-icon h-6 w-6 text-green-600 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </h2>
                        <div class="accordion-content">
                            <div class="pb-6">
                                <p class="text-base text-gray-700"> We manage the complex process of certifying your carbon reductions under premier international standards like <strong>Verra and Gold Standard</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-b border-gray-300"> <h2>
                            <button type="button" class="accordion-header flex w-full items-center justify-between py-6 text-left">
                                <span class="text-xl font-semibold text-gray-900"> Access to Global Carbon Markets
                                </span>
                                <svg class="accordion-icon h-6 w-6 text-green-600 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"> <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </h2>
                        <div class="accordion-content">
                            <div class="pb-6">
                                <p class="text-base text-gray-700"> Through Rlabb’s verified partners, we provide direct access to global markets, allowing you to monetize your certified carbon credits.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>
    <script>
        // Register GSAP plugins
        gsap.registerPlugin(ScrollTrigger);

        // Wait for the document to be ready
        document.addEventListener("DOMContentLoaded", function() {

            const container = ".home-esg-container";

            // --- ANIMATION 1: Section Header ---
            gsap.from(`${container} .esg-header > *`, {
                opacity: 0,
                x: -50, // Slide in from the left
                duration: 1,
                ease: "power3.out",
                stagger: 0.2, // Animate h2, then p, then cta
                scrollTrigger: {
                    trigger: `${container} .esg-header`,
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });

            // --- ANIMATION 2: Accordion List (Fade in as a block) ---
            gsap.from(`${container} .accordion-list`, {
                opacity: 0,
                x: 50, // Slide in from the right
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: `${container} .accordion-list`,
                    start: "top 80%",
                    toggleActions: "play none none none"
                }
            });


            // --- ANIMATION 3: The "Super Stylish" Accordion Logic ---
            
            const accordions = gsap.utils.toArray(".accordion-item");

            accordions.forEach(item => {
                const header = item.querySelector(".accordion-header");
                const content = item.querySelector(".accordion-content");
                const icon = item.querySelector(".accordion-icon");

                // Set initial state (closed)
                gsap.set(content, { maxHeight: 0 });

                header.addEventListener("click", () => {
                    // Check if it's already open
                    const isOpen = item.classList.contains("is-open");

                    if (isOpen) {
                        // --- CLOSE IT ---
                        gsap.to(content, {
                            maxHeight: 0,
                            duration: 0.5,
                            ease: "power3.inOut"
                        });
                        gsap.to(icon, {
                            rotate: 0, // Animate icon back to "+"
                            duration: 0.5,
                            ease: "power3.inOut"
                        });
                        item.classList.remove("is-open");
                    } else {
                        // --- OPEN IT ---
                        gsap.to(content, {
                            maxHeight: content.scrollHeight, // Animate to its full natural height
                            duration: 0.7,
                            ease: "power3.inOut"
                        });
                        gsap.to(icon, {
                            rotate: 45, // Animate icon to "x"
                            duration: 0.5,
                            ease: "power3.inOut"
                        });
                        item.classList.add("is-open");
                    }
                });
            });

        });
    </script>

</body>
</html>