<?php
// --- Client Data Array ---
// We now use the 6 new image paths and have created new data to match.
$clientsData = [
  [
    "id" => 1,
    "name" => "Business World",
    "image" => "Assets/download1.png",
    "industry" => "Global Media",
    "partnershipYear" => 2021,
    "location" => "New York, USA",
    "testimonial" => "Their strategic insights have transformed our global outreach and digital presence."
  ],
  [
    "id" => 2,
    "name" => "Economic Times",
    "image" => "Assets/download5.png",
    "industry" => "Financial News",
    "partnershipYear" => 2020,
    "location" => "Mumbai, India",
    "testimonial" => "A flawless execution on a complex data visualization platform. Truly best-in-class."
  ],
  [
    "id" => 3,
    "name" => "Forbes",
    "image" => "Assets/download3.png",
    "industry" => "Business Publishing",
    "partnershipYear" => 2022,
    "location" => "Jersey City, USA",
    "testimonial" => "They understood our brand's legacy while pushing us into a new digital-first era."
  ],
  [
    "id" => 4,
    "name" => "Outlook",
    "image" => "Assets/download7.png",
    "industry" => "Current Affairs",
    "partnershipYear" => 2019,
    "location" => "New Delhi, India",
    "testimonial" => "A reliable and creative partner. They consistently exceed our expectations on every project."
  ],
  [
    "id" => 5,
    "name" => "Republic",
    "image" => "Assets/download2.png",
    "industry" => "Broadcast Media",
    "partnershipYear" => 2023,
    "location" => "Mumbai, India",
    "testimonial" => "The new streaming infrastructure is seamless and has boosted our viewership significantly."
  ],
  [
    "id" => 6,
    "name" => "Silicon India",
    "image" => "Assets/download4.png",
    "industry" => "Technology & Business",
    "partnershipYear" => 2018,
    "location" => "Bangalore, India",
    "testimonial" => "Their vibrant campaign captured the innovative spirit of our brand perfectly."
  ],
];

// Calculate carousel variables for PHP loop
$numClients = count($clientsData);
$angleStep = 360 / $numClients;
$zTranslate = 300; // Radius of the carousel
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Featured In - Our Partners</title>
    
    <style>
        /* --- Base & Font Setup --- */
        :root {
            --brand-green: #059669; /* forest green */
            --brand-green-light: #10B981;
            --brand-green-dark: #065f46;
            --brand-green-faint: rgba(16, 185, 129, 0.1);
            --brand-green-faint-lines: rgba(16, 185, 129, 0.2);
            --bg-color: #ffffff;
            --text-primary: #1f2937; /* dark gray */
            --text-secondary: #4b5563; /* medium gray */
            --bg-light-gray: #f3f4f6; /* light gray for panel */
            --border-color: rgba(107, 114, 128, 0.2);
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
        }

        /* --- Main Section --- */
        .client-section {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
            overflow: hidden;
            padding: 5rem 1rem;
            box-sizing: border-box;
        }

        /* --- Animated Grid (Green Forest Theme) --- */
        .animated-grid {
            position: absolute;
            inset: 0;
            z-index: 0;
            height: 100%;
            width: 100%;
        }
        .animated-grid-bg {
            position: absolute;
            inset: 0;
            height: 100%;
            width: 100%;
            background-color: var(--bg-color);
            background-image:
                linear-gradient(to right, var(--brand-green-faint-lines) 1px, transparent 1px),
                linear-gradient(to bottom, var(--brand-green-faint-lines) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .animated-grid-gradient {
            position: absolute;
            inset: 0;
            z-index: 10;
            background-image: linear-gradient(to bottom, var(--bg-color), rgba(255, 255, 255, 0.9), var(--bg-color));
        }

        /* --- Booting Overlay --- */
        .booting-overlay {
            position: absolute;
            inset: 0;
            z-index: 50;
            background-color: var(--bg-color);
            transition: opacity 1s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .booting-overlay.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .booting-content {
            text-align: center;
        }
        .booting-text {
            color: var(--brand-green);
            font-family: monospace;
        }
        .booting-loader-bar {
            width: 16rem; /* 256px */
            height: 4px;
            background-color: var(--brand-green-faint);
            margin-top: 0.5rem;
            overflow: hidden;
            border-radius: 9999px;
        }
        .booting-loader-progress {
            height: 100%;
            background-color: var(--brand-green);
            animation: load 1s ease-out forwards;
            border-radius: 9999px;
        }
        @keyframes load {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        /* --- Main Content Wrapper --- */
        .content-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 80rem; /* 1280px */
            margin: 0 auto;
            transition: opacity 1s;
            opacity: 1;
        }
        .content-wrapper.booting {
            opacity: 0;
        }

        /* --- Header --- */
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        .header-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-light-gray);
            border: 1px solid var(--border-color);
            border-radius: 9999px;
            padding: 0.5rem 1.5rem;
            margin-bottom: 1rem;
        }
        .header-badge svg {
            width: 1.25rem;
            height: 1.25rem;
            color: var(--brand-green);
            margin-right: 0.75rem;
        }
        .header-badge span {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-secondary);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .section-header h1 {
            font-size: 3rem; /* 4xl */
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
            margin-top: 1rem; /* Added margin since badge is gone */
        }
        .section-header p {
            margin-top: 1rem;
            max-width: 48rem; /* max-w-3xl */
            margin-left: auto;
            margin-right: auto;
            color: var(--text-secondary);
            font-size: 1.125rem; /* text-lg */
        }
        @media (min-width: 768px) {
            .section-header h1 {
                font-size: 3.75rem; /* 6xl */
            }
        }

        /* --- Main Grid Layout --- */
        .main-content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .main-content-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        /* --- Left Panel: Client Details --- */
        .client-detail-wrapper {
            grid-column: span 1 / span 1;
            order: 2;
        }
        @media (min-width: 1024px) {
            .client-detail-wrapper {
                order: 1;
            }
        }
        
        .client-detail-panel {
            position: relative;
            z-index: 20;
            width: 100%;
            max-width: 28rem;
            border-radius: 0.5rem;
            background-color: var(--bg-light-gray);
            padding: 1.5rem;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .client-detail-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .client-detail-header {
            font-size: 1.875rem; /* 3xl */
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: 0.02em;
            height: 2.25rem; /* Fixed height for typewriter */
        }
        .client-detail-divider {
            height: 1px;
            background-image: linear-gradient(to right, var(--brand-green-light), transparent);
        }

        /* Info Block (for client details) */
        .info-block {
            transition: all 0.5s ease-out;
            opacity: 0;
            transform: translateX(1rem);
        }
        .info-block.is-visible {
            opacity: 1;
            transform: translateX(0);
        }
        .info-block-content {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }
        .info-block-icon {
            margin-top: 4px;
            flex-shrink: 0;
            color: var(--brand-green);
        }
        .info-block-icon svg {
            width: 1.25rem;
            height: 1.25rem;
        }
        .info-block-text-label {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--brand-green-dark);
        }
        .info-block-text-value {
            font-size: 1rem;
            color: var(--text-secondary);
        }
        
        /* --- Center/Right Panel: Carousel & Projector --- */
        .carousel-projector-wrapper {
            grid-column: span 1 / span 1;
            order: 1;
            min-height: 500px;
            position: relative;
        }
        @media (min-width: 1024px) {
            .carousel-projector-wrapper {
                grid-column: span 2 / span 2;
                order: 2;
                min-height: 600px;
            }
        }
        
        .carousel-perspective-base {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            perspective: 1000px;
        }

        /* 3D Carousel Container */
        .carousel-container {
            position: relative;
            width: 12rem; /* 192px */
            height: 12rem; /* 192px */
            transition: transform 1s ease-in-out;
            transform-style: preserve-3d;
        }
        @media (min-width: 768px) {
            .carousel-container {
                width: 16rem; /* 256px */
                height: 16rem; /* 256px */
            }
        }
        
        /* Individual Carousel Item */
        .carousel-item {
            position: absolute;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .carousel-item-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background-color: rgba(255, 255, 255, 0.05); /* Keep a slight bg */
            padding: 0.5rem;
            border-radius: 9999px;
            border: 1px solid var(--border-color);
            transition: all 0.3s;
            opacity: 0.3;
        }
        .carousel-item:hover .carousel-item-image {
            opacity: 1;
        }
        .carousel-item-image.active-hidden {
            opacity: 0; /* Hide the one that's in the main display */
        }

        /* Central Projector Container */
        .projector-container {
            position: absolute;
            inset: 0;
        }

        /* Holographic Display */
        .holographic-display {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Projector Base (Green Theme) */
        .projector-base {
            position: absolute;
            bottom: 20%;
            width: 12rem;
            height: 2rem;
            background-color: var(--bg-light-gray);
            border-radius: 0.5rem 0.5rem 0 0;
            border-top: 2px solid var(--border-color);
            border-left: 2px solid var(--border-color);
            border-right: 2px solid var(--border-color);
            box-shadow: 0 0 20px var(--brand-green-faint);
        }
        .projector-light {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 1rem;
            height: 1rem;
            background-color: var(--brand-green);
            border-radius: 9999px;
            animation: pulse 1.5s infinite;
        }

        /* Holographic Cone Effect (Green Theme) */
        .projector-cone {
            position: absolute;
            bottom: calc(20% + 2rem);
            width: 12rem;
            height: 12rem;
            background-image: linear-gradient(to top, var(--brand-green-faint), transparent);
            transition: all 0.5s ease-in-out;
            clip-path: polygon(20% 100%, 80% 100%, 100% 0, 0 0);
            opacity: 1;
        }
        .projector-cone.changing {
            opacity: 0;
        }

        /* The actual logo display */
        .projector-logo-wrapper {
            position: absolute;
            top: 25%;
            z-index: 10;
            transition: all 0.7s ease-in-out;
        }
        .projector-logo-content {
            position: relative;
            width: 12rem;
            height: 12rem;
            transition: all 0.7s ease-in-out;
            opacity: 1;
            transform: scale(1) rotate(0);
        }
        .projector-logo-content.changing {
            opacity: 0;
            transform: scale(0.5) rotate(-45deg);
        }
        @media (min-width: 768px) {
            .projector-logo-content {
                width: 16rem;
                height: 16rem;
            }
        }
        
        .projector-logo-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 1rem;
            background-color: var(--brand-green-faint);
            border-radius: 9999px;
            border: 2px solid var(--border-color);
            animation: float 6s ease-in-out infinite;
        }

        /* Outer glowing rings (Green Theme) */
        .projector-ring-1, .projector-ring-2 {
            position: absolute;
            border-radius: 9999px;
        }
        .projector-ring-1 {
            inset: 0;
            border: 2px solid var(--brand-green);
            animation: pulse-slow 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        .projector-ring-2 {
            inset: 0.5rem;
            border: 1px solid var(--brand-green);
            animation: pulse-slower 5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            animation-delay: 0.5s;
        }

        /* --- Animation Keyframes --- */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        @keyframes pulse-slow {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.05); opacity: 0.8; }
        }
        @keyframes pulse-slower {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.03); opacity: 0.5; }
        }
    </style>
</head>
<body>

    <section class="client-section">
        <div class="animated-grid">
            <div class="animated-grid-bg"></div>
            <div class="animated-grid-gradient"></div>
        </div>
        
        <div class="booting-overlay" id="booting-overlay">
            <div class="booting-content">
                <p class="booting-text">[INITIALIZING PARTNER_DISPLAY_v1.0...]</p>
                <div class="booting-loader-bar">
                    <div class="booting-loader-progress"></div>
                </div>
            </div>
        </div>

        <div class="content-wrapper booting" id="content-wrapper">
            <header class="section-header">
                <h1>Featured In</h1>
                <p>A showcase of our valued partners and collaborations.</p>
            </header>
            <main class="main-content-grid">
                
                <div class="client-detail-wrapper">
                    <div class="client-detail-panel" id="client-detail-panel">
                        <div class="client-detail-content">
                            <h2 class="client-detail-header" id="client-name-display"></h2>
                            <div class="client-detail-divider"></div>
                            
                            <div class="info-block" data-infoblock-id="industry">
                                <div class="info-block-content">
                                    <div class="info-block-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><path d="M7 7h3v3H7z"/><path d="M14 7h3v3h-3z"/><path d="M7 14h3v3H7z"/><path d="M14 14h3v3h-3z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="info-block-text-label">Industry</p>
                                        <p class="info-block-text-value" id="client-info-industry"></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="info-block" data-infoblock-id="location">
                                <div class="info-block-content">
                                    <div class="info-block-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="info-block-text-label">Location</p>
                                        <p class="info-block-text-value" id="client-info-location"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-block" data-infoblock-id="partnershipYear">
                                <div class="info-block-content">
                                    <div class="info-block-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="info-block-text-label">Partners Since</p>
                                        <p class="info-block-text-value" id="client-info-partnershipYear"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="info-block" data-infoblock-id="testimonial">
                                <div class="info-block-content">
                                    <div class="info-block-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="info-block-text-label">Testimonial</p>
                                        <p class="info-block-text-value" id="client-info-testimonial"></p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="carousel-projector-wrapper">
                    <div class="carousel-perspective-base">
                        
                        <div class="carousel-container" id="carousel-container" style="transform: rotateY(0deg);">
                            <?php foreach ($clientsData as $index => $client): 
                                $angle = $index * $angleStep;
                            ?>
                                <div class="carousel-item" 
                                     data-index="<?php echo $index; ?>" 
                                     style="transform: rotateY(<?php echo $angle; ?>deg) translateZ(<?php echo $zTranslate; ?>px);">
                                    <img
                                        src="<?php echo htmlspecialchars($client['image']); ?>"
                                        alt="<?php echo htmlspecialchars($client['name']); ?>"
                                        class="carousel-item-image <?php echo $index === 0 ? 'active-hidden' : ''; ?>"
                                        id="carousel-img-<?php echo $client['id']; ?>"
                                    />
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="projector-container">
                            <div class="holographic-display">
                                <div class="projector-base">
                                    <div class="projector-light"></div>
                                </div>
                                <div class="projector-cone" id="projector-cone"></div>
                                <div class="projector-logo-wrapper">
                                    <div class="projector-logo-content" id="projector-logo-content">
                                        <img
                                            id="projector-logo-image"
                                            src="<?php echo htmlspecialchars($clientsData[0]['image']); ?>"
                                            alt="<?php echo htmlspecialchars($clientsData[0]['name']); ?> logo"
                                            class="projector-logo-image"
                                        />
                                        <div class="projector-ring-1"></div>
                                        <div class="projector-ring-2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </section>

    <script>
        // Embed the client data from PHP into JavaScript
        const clientsData = <?php echo json_encode($clientsData); ?>;
        const angleStep = <?php echo $angleStep; ?>;
        const numClients = <?php echo $numClients; ?>;

        // --- State Variables ---
        let activeIndex = 0;
        let isChanging = false;
        let isBooting = true;
        let cycleTimer;

        // --- DOM Element References ---
        let carousel, contentWrapper, bootingOverlay;
        let clientNameDisplay, clientInfoIndustry, clientInfoLocation, clientInfoPartnershipYear, clientInfoTestimonial;
        let projectorCone, projectorLogoContent, projectorLogoImage;
        let carouselItems, carouselImages, infoBlocks;

        /**
         * Typewriter effect for the client name
         */
        function typewriterEffect(element, text, delay = 50) {
            let i = 0;
            element.innerHTML = ""; // Clear existing text
            
            function type() {
                if (i < text.length) {
                    element.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, delay);
                }
            }
            type();
        }

        /**
         * Animate the info blocks
         */
        function animateInfoBlocks() {
            infoBlocks.forEach((block, index) => {
                // Reset animation
                block.classList.remove('is-visible');
                
                // Stagger the animation start
                setTimeout(() => {
                    block.classList.add('is-visible');
                }, 200 + (index * 100)); // Staggered delay
            });
        }

        /**
         * Update the left detail panel with the new client's info
         */
        function updateClientDetails(client) {
            if (!client) return;

            // Start typewriter for the name
            typewriterEffect(clientNameDisplay, client.name);

            // Update all other info
            clientInfoIndustry.textContent = client.industry;
            clientInfoLocation.textContent = client.location;
            clientInfoPartnershipYear.textContent = client.partnershipYear;
            clientInfoTestimonial.textContent = `"${client.testimonial}"`;

            // Trigger the animations for the info blocks
            animateInfoBlocks();
        }

        /**
         * Update the central holographic display
         */
        function updateHolographicDisplay(client) {
            if (!client) return;
            
            projectorLogoImage.src = client.image;
            projectorLogoImage.alt = `${client.name} logo`;
        }

        /**
         * Main function to select a client
         */
        function selectClient(index) {
            if (index === activeIndex || isChanging) return;
            
            isChanging = true;

            // 1. Add 'changing' classes to start animations
            projectorCone.classList.add('changing');
            projectorLogoContent.classList.add('changing');

            // 2. Hide the *new* active image in the carousel ring
            const newActiveImage = document.getElementById(`carousel-img-${clientsData[index].id}`);
            if (newActiveImage) {
                newActiveImage.classList.add('active-hidden');
            }
            // 3. Unhide the *old* active image in the carousel ring
            const oldActiveImage = document.getElementById(`carousel-img-${clientsData[activeIndex].id}`);
            if (oldActiveImage) {
                oldActiveImage.classList.remove('active-hidden');
            }

            // 4. Wait for the "out" animation to finish
            setTimeout(() => {
                // Update the active index
                activeIndex = index;

                // Update the carousel rotation
                carousel.style.transform = `rotateY(${-activeIndex * angleStep}deg)`;

                // Update the content
                updateClientDetails(clientsData[activeIndex]);
                updateHolographicDisplay(clientsData[activeIndex]);

                // 5. Remove 'changing' classes to trigger "in" animation
                projectorCone.classList.remove('changing');
                projectorLogoContent.classList.remove('changing');

                // 6. Set changing flag to false after "in" animation
                setTimeout(() => {
                    isChanging = false;
                }, 500); // Must match the animation duration

            }, 500); // This duration should match the transition time
        }
        
        /**
         * Start the auto-cycle timer
         */
        function startAutoCycle() {
            if (cycleTimer) clearInterval(cycleTimer);
            cycleTimer = setInterval(() => {
                const nextIndex = (activeIndex + 1) % numClients;
                selectClient(nextIndex);
            }, 5000); // Change client every 5 seconds
        }

        /**
         * Initialize the component on page load
         */
        document.addEventListener('DOMContentLoaded', () => {
            // --- Get all DOM references ---
            carousel = document.getElementById('carousel-container');
            contentWrapper = document.getElementById('content-wrapper');
            bootingOverlay = document.getElementById('booting-overlay');
            
            clientNameDisplay = document.getElementById('client-name-display');
            clientInfoIndustry = document.getElementById('client-info-industry');
            clientInfoLocation = document.getElementById('client-info-location');
            clientInfoPartnershipYear = document.getElementById('client-info-partnershipYear');
            clientInfoTestimonial = document.getElementById('client-info-testimonial');
            
            projectorCone = document.getElementById('projector-cone');
            projectorLogoContent = document.getElementById('projector-logo-content');
            projectorLogoImage = document.getElementById('projector-logo-image');
            
            carouselItems = document.querySelectorAll('.carousel-item');
            infoBlocks = document.querySelectorAll('.info-block');

            // --- Initial Boot-up Sequence ---
            setTimeout(() => {
                isBooting = false;
                bootingOverlay.classList.add('hidden');
                contentWrapper.classList.remove('booting');
                
                // Start animations and cycles *after* boot-up
                updateClientDetails(clientsData[0]); // Load initial client
                startAutoCycle();
            }, 1500); // Matches the boot animation

            // --- Add Click Handlers to Carousel Items ---
            carouselItems.forEach(item => {
                const index = parseInt(item.dataset.index, 10);
                item.addEventListener('click', () => {
                    selectClient(index);
                    // Reset auto-cycle timer on manual click
                    startAutoCycle();
                });
            });
        });
    </script>

</body>
</html>