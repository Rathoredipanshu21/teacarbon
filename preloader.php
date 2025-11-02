<!-- 
  This preloader is designed to be included at the very top 
  of your <body> tag in index.php.
-->

<!-- 
  We need to load Tailwind and GSAP here so the preloader itself 
  can be styled and animated without waiting for other files.
-->
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

<style>
    /* We use a <style> tag here so these styles are applied immediately 
      and prevent any "flash" of unstyled content.
      The background color MUST be set here.
    */
    #preloader {
        position: fixed;
        inset: 0; /* (top: 0, right: 0, bottom: 0, left: 0) */
        z-index: 9999;
        /* This is the "Forest Green" background color */
        background-color: #14532d; /* This is green-900 */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        font-family: 'Inter', sans-serif;
        /* --- FIX: Prevents any internal content from overflowing --- */
        overflow: hidden; 
    }

    /* This hints to the browser that we will be animating 
      these elements, resulting in a smoother animation.
    */
    .preloader-logo,
    .preloader-text,
    .preloader-hand,
    .preloader-subtitle,
    .preloader-bar-inner {
        will-change: transform, opacity, width;
    }
    
    /* This class will hold the text and hand icon together */
    .welcome-container {
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<!-- 
  The HTML structure for the preloader. 
-->
<div id="preloader">
    
    <!-- The Logo -->
    <img 
      src="Assets/favicon1.png" 
      alt="Loading Logo" 
      class="preloader-logo h-20 w-20"
      onerror="this.style.display='none'" 
    >
    
    <!-- The stylish Text & Namaste Icon -->
    <div class="welcome-container mt-6">
        <p class="preloader-text text-xl font-semibold text-gray-100 tracking-wide">
            Welcome to Tea Carbon
        </p>
        <!-- The namaste icon, with a class for GSAP to target -->
        <span class="preloader-hand text-2xl ml-2">🙏</span>
    </div>

    <!-- The professional subtitle -->
    <p class="preloader-subtitle text-base text-gray-300 mt-2 text-center px-4">
        Loading the official Tea Carbon experience...
    </p>

    <!-- The stylish Loading Bar -->
    <div class="preloader-bar w-48 h-1 bg-white/20 rounded-full mt-6 overflow-hidden">
        <div class="preloader-bar-inner h-full bg-white rounded-full"></div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // --- 0. SET PAGE STATE ---
        // --- FIX: Lock the page from scrolling while preloader is active ---
        gsap.set("html, body", { overflow: "hidden" });
        gsap.set("#main-content", { opacity: 0 });

        // --- 1. SET INITIAL STATES ---
        gsap.set(".preloader-logo", { scale: 0.5, opacity: 0 });
        gsap.set(".preloader-text", { y: 10, opacity: 0 });
        gsap.set(".preloader-hand", { opacity: 0, scale: 0.8 });
        gsap.set(".preloader-subtitle", { y: 10, opacity: 0 });
        gsap.set(".preloader-bar-inner", { width: "0%" }); 

        // --- 2. CREATE THE ANIMATION TIMELINE ---
        const tl = gsap.timeline();
        
        // This is your 2-second duration
        const totalDuration = 2; 

        // Logo fades/scales in
        tl.to(".preloader-logo", { 
            duration: 0.6, 
            scale: 1, 
            opacity: 1, 
            ease: "power2.out" 
        });
        
        // Welcome Text + Namaste Icon fade in together
        tl.to([".preloader-text", ".preloader-hand"], {
            duration: 0.6,
            y: 0, // for text
            opacity: 1,
            scale: 1, // for icon
            ease: "power2.out",
            stagger: 0.1 // tiny delay between them
        }, "-=0.4"); // Overlap with logo

        // Subtitle fades in after the main title
        tl.to(".preloader-subtitle", {
            duration: 0.5,
            y: 0,
            opacity: 0.8, // Make it slightly less bright than the title
            ease: "power2.out"
        }, "-=0.2"); // Overlap with previous

        // Animate the loading bar to fill up
        tl.to(".preloader-bar-inner", {
            duration: 1.5, // Bar takes 1.5s to fill
            width: "100%",
            ease: "power1.out"
        }, 0.2); // Start the bar 0.2s after the preloader starts

        // --- 3. CREATE THE "HAND-OFF" ---
        // At the 2-second mark, fade out the preloader and fade in the content.
        
        tl.to("#preloader", {
            duration: 0.7, // Fade out duration
            opacity: 0,
            ease: "power2.inOut",
            onComplete: () => {
                // Completely remove the preloader from the page when done
                document.getElementById("preloader").style.display = "none";
                // --- FIX: Re-enable scrolling on the page ---
                gsap.set("html, body", { overflow: "auto" });
            }
        }, `<${totalDuration}`); // Start this animation AT 2 seconds

        tl.to("#main-content", {
            duration: 0.9, // Fade in duration
            opacity: 1,
            ease: "power2.inOut"
        }, `<${totalDuration}`); // Start fading in the content at the same time

    });
</script>

