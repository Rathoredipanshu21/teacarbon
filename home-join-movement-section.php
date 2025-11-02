<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join the Movement</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">

    <style>
        /* Apply the stylish font to the whole page */
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden; /* Prevent horizontal scrollbars */
        }
    </style>
</head>
<body class="bg-black"> <section class="home-join-container relative w-full min-h-screen text-white overflow-hidden">
        
        <img 
            src="https://images.unsplash.com/photo-1743401404293-0734bb7b5a42?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fHRlYSUyMGZpZWxkc3xlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
            alt="Darjeeling tea fields"
            
            class="parallax-bg absolute left-0 top-0 w-full h-[130%] object-cover"
            
            style="will-change: transform;">
        
        <div class="absolute inset-0 bg-black/60"></div>

        <div class="relative z-10 min-h-screen flex flex-col justify-center items-center text-center p-6">
            
            <h2 class="text-5xl md:text-7xl font-black text-white"
                data-aos="fade-up">
                Be Part of Project Green Darjeeling
            </h2>
            
            <p class="mt-6 text-lg max-w-2xl text-gray-200"
               data-aos="fade-up" data-aos-delay="200">
                Whether you are a tea estate owner, investor, policymaker, researcher, or climate advocate — your contribution matters.
            </p>
            
            <p class="mt-8 text-xl max-w-3xl text-white font-medium"
               data-aos="fade-up" data-aos-delay="300">
                Join us in building a model of sustainability where every leaf tells a story of innovation, hope, and harmony with nature.
            </p>

            <div class="mt-12 flex flex-col sm:flex-row flex-wrap justify-center gap-4"
                 data-aos="fade-up" data-aos-delay="400">
                
                <a href="contact" 
                   class="inline-block px-8 py-4 rounded-full bg-green-600 text-white font-semibold shadow-lg transition-all duration-300 hover:bg-green-500 hover:shadow-xl transform hover:scale-105">
                    🌿 Get Involved
                </a>
                
                <a href="contact" 
                   class="inline-block px-8 py-4 rounded-full bg-white/10 border border-white/30 text-white font-semibold backdrop-blur-sm shadow-lg transition-all duration-300 hover:bg-white hover:text-black hover:border-white transform hover:scale-105">
                    Investor Enquiries
                </a>
                
                <a href="contact" 
                   class="inline-block px-8 py-4 rounded-full bg-transparent border border-white/50 text-white font-semibold shadow-lg transition-all duration-300 hover:bg-white/20 transform hover:scale-105">
                    🤝 Collaborate With Us
                </a>
            </div>

        </div>
    </section>
    


    <script>
        // 1. Initialize AOS
        // (This handles all the 'data-aos' fade-up animations)
        AOS.init({
            once: true, // Only animate once
            duration: 1000, // "Smooth" 1-second animation
            easing: 'ease-in-out',
        });

        // 2. Initialize GSAP & ScrollTrigger
        // (This handles the "super stylish" smooth parallax)
        gsap.registerPlugin(ScrollTrigger);

        document.addEventListener("DOMContentLoaded", function() {

            // GSAP PARALLAX ANIMATION
            // This selects the background image
            gsap.to(".parallax-bg", {
                // This 'yPercent' move is the "smooth" effect.
                // It moves the image *up* by 20% as you scroll *down*
                // This makes it move slower than the content.
                yPercent: -20, 
                ease: "none", // 'none' is critical for a smooth scroll-linked animation
                
                scrollTrigger: {
                    trigger: ".home-join-container", // The section itself
                    start: "top top", // Start when the top of the section hits the top of the screen
                    end: "bottom top", // End when the bottom of the section hits the top of the screen
                    scrub: true // This is the magic: it links the animation to the scrollbar
                }
            });
            
        });
    </script>

</body>
</html>