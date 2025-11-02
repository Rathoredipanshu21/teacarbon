<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Tea Carbon</title>
        <link rel="icon" type="image/png" href="Assets/favicon1.png">


    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    
    <!-- AOS (Animate on Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" defer></script>
    
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Base styling */
        body {
            font-family: 'Inter', sans-serif;
            /* Prevents horizontal scrollbars from animations */
            overflow-x: hidden;
            background-color: #14532d; /* Forest Green */
        }

        /* Custom Tailwind Colors (from footer.php) */
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'forest-deep': '#14532d', /* Your green-900 */
                        'forest-light': '#166534', /* green-800 */
                        'accent-bright': '#22c55e', /* green-500 */
                        'accent-dim': '#bbf7d0', /* green-200 */
                    }
                }
            }
        }

        /* Stylish form focus styles */
        .form-input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.3);
            outline: none;
        }

        /* Subtle animation for the scroll-down indicator */
        @keyframes bounce-arrow {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(10px);
            }
        }
        .animate-bounce-arrow {
            animation: bounce-arrow 2s infinite;
        }

        /* FAQ Accordion Styles */
        .faq-item summary {
            cursor: pointer;
            list-style: none; /* Remove default triangle */
        }
        .faq-item summary::-webkit-details-marker {
            display: none; /* Hide for Chrome */
        }
        /* Custom chevron icon */
        .faq-item summary .icon {
            transition: transform 0.2s ease-in-out;
        }
        .faq-item[open] summary .icon {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="bg-forest-deep">

    <!-- Include your existing navbar -->
    <?php include 'navbar.php'; ?>

    <!-- 
      =================================
      Stylish Hero Section (GSAP)
      =================================
    -->
    <section class="hero-section h-screen w-full relative flex flex-col justify-center items-center text-white p-6 overflow-hidden">
        
        <!-- Background Image with Pan/Zoom effect -->
        <!-- I've used a more attractive placeholder. Replace with your actual image. -->
        <img 
            src="https://images.unsplash.com/photo-1602130783992-6209cae2c589?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjJ8fHRlYSUyMGZpZWxkfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600"
            alt="Lush tea plantation"
            class="hero-image absolute inset-0 w-full h-full object-cover"
        >
        <!-- Dark overlay for readability -->
        <div class="absolute inset-0 bg-black/50"></div>
        
        <div class="hero-text relative z-10 text-center flex flex-col items-center">
            <!-- GSAP will animate each line -->
            <div class="overflow-hidden py-2">
                <h1 class="hero-line text-4xl sm:text-6xl md:text-7xl font-black max-w-4xl translate-y-full">
                    Get in Touch
                </h1>
            </div>
            <div class="overflow-hidden py-1">
                <p class="hero-line text-xl sm:text-2xl font-light text-gray-200 mt-4 max-w-3xl translate-y-full">
                    Let's build a greener future together.
                </p>
            </div>
            <div class="overflow-hidden py-1">
                 <p class="hero-line text-base sm:text-lg mt-6 font-light text-gray-300 max-w-3xl translate-y-full">
                    Whether you're a farmer, investor, researcher, or just passionate about sustainability, we’d love to hear from you.
                 </p>
            </div>
        </div>
        
        <!-- Animated Scroll Down Indicator -->
        <div class="hero-scroll absolute bottom-10 left-1/2 -translate-x-1/2 z-10 opacity-0">
            <svg class="w-8 h-8 text-white animate-bounce-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </section>

    <!-- 
      =================================
      Main Contact Section (AOS + Sticky)
      =================================
    -->
    <div class="contact-section-wrapper bg-white text-gray-900 py-24 sm:py-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <!-- Section Header -->
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold tracking-tight text-forest-deep sm:text-4xl">
                    Contact Information
                </h2>
                <p class="mt-4 text-lg leading-8 text-gray-600">
                    We're here to help and answer any question you might have.
                </p>
            </div>

            <!-- NEW Grid: Left (Sticky) / Right (Scrolling) -->
            <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24">
                
                <!-- === Left Side: Contact Details (Sticky) === -->
                <!-- The `lg:sticky top-24` makes it stick on large screens -->
                <div class="contact-details lg:sticky top-24 h-fit" data-aos="fade-right" data-aos-delay="200">
                    <h3 class="text-2xl font-bold text-gray-900">
                        Our Office
                    </h3>
                    <p class="mt-4 text-lg text-gray-600">
                        Reach out to us via phone, email, or visit our office.
                    </p>
                    
                    <ul class="mt-10 space-y-8">
                        <!-- Address (from footer.php) -->
                        <li class="flex items-start group">
                            <div class="flex-shrink-0">
                                <span class="flex items-center justify-center h-12 w-12 rounded-full bg-green-50 text-forest-deep group-hover:bg-forest-deep group-hover:text-white transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </span>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Address</h4>
                                <p class="mt-1 text-gray-600">128 City Road, London, United Kingdom, EC1V 2NX</p>
                            </div>
                        </li>
                        
                        <!-- Phone (from footer.php) -->
                        <li class="flex items-start group">
                            <div class="flex-shrink-0">
                                <span class="flex items-center justify-center h-12 w-12 rounded-full bg-green-50 text-forest-deep group-hover:bg-forest-deep group-hover:text-white transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </span>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Phone</h4>
                                <a href="tel:+447723554192" class="mt-1 text-gray-600 hover:text-forest-deep transition-colors">+447723554192</a>
                            </div>
                        </li>

                        <!-- Email (from footer.php) -->
                        <li class="flex items-start group">
                            <div class="flex-shrink-0">
                                <span class="flex items-center justify-center h-12 w-12 rounded-full bg-green-50 text-forest-deep group-hover:bg-forest-deep group-hover:text-white transition-all duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </span>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Email</h4>
                                <a href="mailto:info@rlabbinnovation.uk" class="mt-1 text-gray-600 hover:text-forest-deep transition-colors">info@rlabbinnovation.uk</a>
                            </div>
                        </li>
                    </ul>

                    <!-- Social Icons (from footer.php) -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <h4 class="text-lg font-semibold text-gray-900">Follow Us</h4>
                        <div class="flex space-x-6 mt-4">
                            <a href="#" class="text-gray-500 hover:text-forest-deep transform hover:scale-125 transition-all duration-300" aria-label="Facebook">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.294h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"></path></svg>
                            </a>
                            <a href="#" class="text-gray-500 hover:text-forest-deep transform hover:scale-125 transition-all duration-300" aria-label="Twitter">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"></path></svg>
                            </a>
                            <a href="https://www.linkedin.com/company/rlab-club/" class="text-gray-500 hover:text-forest-deep transform hover:scale-125 transition-all duration-300" aria-label="LinkedIn">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path></svg>
                            </a>
                            <a href="#" class="text-gray-500 hover:text-forest-deep transform hover:scale-125 transition-all duration-300" aria-label="Instagram">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4s1.791-4 4-4 4 1.79 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- === Right Side: Contact Form (Scrolling) === -->
                <!-- Note: This column now scrolls, while the left one sticks -->
                <div class="contact-form-wrapper" data-aos="fade-left" data-aos-delay="400">
                    <!-- NEW: Stylish "Glassmorphism" container -->
                    <div class="contact-form bg-forest-light text-white p-8 sm:p-12 rounded-2xl shadow-2xl backdrop-blur-sm bg-opacity-90 border border-white/10">
                        
                        <!-- Form Success Message (Hidden by default) -->
                        <div id="form-success" class="hidden text-center py-10">
                            <svg class="w-16 h-16 text-accent-bright mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h3 class="mt-4 text-2xl font-semibold">Message Sent!</h3>
                            <p class="mt-2 text-gray-300">Thank you for reaching out. We'll get back to you soon.</p>
                        </div>

                        <!-- The Form -->
                        <form id="contact-form" action="#" method="POST" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium leading-6 text-gray-200">Full Name</label>
                                <div class="mt-2">
                                    <input type="text" name="name" id="name" autocomplete="name" required
                                        class="form-input block w-full rounded-md border-0 py-2.5 px-3.5 bg-white/5 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-accent-bright sm:text-sm sm:leading-6 transition-all duration-300">
                                </div>
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium leading-6 text-gray-200">Email</label>
                                <div class="mt-2">
                                    <input type="email" name="email" id="email" autocomplete="email" required
                                        class="form-input block w-full rounded-md border-0 py-2.5 px-3.5 bg-white/5 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-accent-bright sm:text-sm sm:leading-6 transition-all duration-300">
                                </div>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium leading-6 text-gray-200">Phone Number (Optional)</label>
                                <div class="mt-2">
                                    <input type="tel" name="phone" id="phone" autocomplete="tel"
                                        class="form-input block w-full rounded-md border-0 py-2.5 px-3.5 bg-white/5 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-accent-bright sm:text-sm sm:leading-6 transition-all duration-300">
                                </div>
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-medium leading-6 text-gray-200">Subject</label>
                                <div class="mt-2">
                                    <input type="text" name="subject" id="subject" autocomplete="off" required
                                        class="form-input block w-full rounded-md border-0 py-2.5 px-3.5 bg-white/5 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-accent-bright sm:text-sm sm:leading-6 transition-all duration-300">
                                </div>
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-medium leading-6 text-gray-200">Message</label>
                                <div class="mt-2">
                                    <textarea name="message" id="message" rows="4" required
                                        class="form-input block w-full rounded-md border-0 py-2.5 px-3.5 bg-white/5 text-white shadow-sm ring-1 ring-inset ring-white/10 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-accent-bright sm:text-sm sm:leading-6 transition-all duration-300"></textarea>
                                </div>
                            </div>
                            <div class="pt-4">
                                <button type="submit" 
                                    class="w-full text-center inline-block px-8 py-3.5 rounded-lg bg-accent-bright text-forest-deep font-semibold shadow-lg transition-all duration-300 hover:bg-white hover:shadow-accent-bright/30 transform hover:-translate-y-1">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 
      =================================
      NEW: FAQ Section
      =================================
    -->
    <section class="bg-gray-50 py-24 sm:py-32" data-aos="fade-up">
        <div class="mx-auto max-w-4xl px-6 lg:px-8">
            <h2 class="text-center text-3xl font-bold tracking-tight text-forest-deep sm:text-4xl">
                Frequently Asked Questions
            </h2>
            <div class="mt-12 space-y-4">
                
                <details class="faq-item bg-white p-6 rounded-lg shadow-sm border border-gray-200 group" open>
                    <summary class="flex justify-between items-center font-semibold text-lg text-gray-900">
                        What is Tea Carbon?
                        <span class="icon">
                            <svg class="w-6 h-6 text-forest-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        Tea Carbon is a pioneering climate-tech mission by Rlabb Innovation Limited. We integrate drone-based analytics, satellite imaging, and carbon intelligence to transform Darjeeling’s tea ecosystem into a model of global sustainability.
                    </div>
                </details>

                <details class="faq-item bg-white p-6 rounded-lg shadow-sm border border-gray-200 group">
                    <summary class="flex justify-between items-center font-semibold text-lg text-gray-900">
                        How can I partner with you?
                        <span class="icon">
                            <svg class="w-6 h-6 text-forest-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        We welcome partnerships with tea estates, investors, technology providers, and research institutions. Please fill out the contact form above with your "Subject" set to "Partnership Inquiry," and our team will get back to you.
                    </div>
                </details>

                <details class="faq-item bg-white p-6 rounded-lg shadow-sm border border-gray-200 group">
                    <summary class="flex justify-between items-center font-semibold text-lg text-gray-900">
                        Are you hiring?
                        <span class="icon">
                            <svg class="w-6 h-6 text-forest-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </summary>
                    <div class="mt-4 text-gray-700 leading-relaxed">
                        We are always looking for passionate individuals to join our mission. You can send your resume and a cover letter to <a href="mailto:info@rlabbinnovation.uk" class="text-forest-deep font-medium hover:underline">info@rlabbinnovation.uk</a> with the subject "Career Inquiry."
                    </div>
                </details>
                
            </div>
        </div>
    </section>

    <!-- 
      =================================
      NEW: Map Section
      =================================
    -->
    <section class="bg-white" data-aos="fade-up">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2482.90708051795!2d-0.0908852842296766!3d51.5149582796364!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48761ca9452c8f79%3A0x89686f3f8d9b1399!2s128%20City%20Rd%2C%20London%20EC1V%202NX%2C%20UK!5e0!3m2!1sen!2sin!4v1678886576123!5m2!1sen!2sin" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
            title="Our Office Location">
        </iframe>
    </section>


    <!-- Include your existing footer -->
    <?php include 'footer.php'; ?>


    <!-- 
      =================================
      JavaScript for Animations
      =================================
    -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            
            // 1. Initialize AOS (Animate on Scroll)
            AOS.init({
                duration: 800,  // Animation duration
                once: true,     // Only animate once
                offset: 50      // Offset (in px) from trigger point
            });

            // 2. Initialize GSAP (Hero Animations)
            gsap.registerPlugin(ScrollTrigger);

            // Create a timeline for the hero load-in animations
            const heroTl = gsap.timeline({ delay: 0.2 });

            // Set initial states (image is set to scale 1.2 in CSS)
            gsap.set(".hero-image", { scale: 1.2, opacity: 1 }); // Start scaled up
            
            // Animate in
            heroTl.to(".hero-image", { 
                scale: 1, // Zoom out to normal
                duration: 2.5, 
                ease: "power3.out" 
            })
            .to(".hero-line", {
                y: 0, // Translate up to reveal
                duration: 1.2,
                stagger: 0.2, // Animate each line
                ease: "power3.out"
            }, "-=2.0") // Overlap with image animation
            .to(".hero-scroll", {
                opacity: 1,
                duration: 1,
                ease: "power3.out"
            }, "-=0.5"); // Fade in at the end

            
            // 3. Form Submission Handler
            const contactForm = document.getElementById('contact-form');
            const formSuccess = document.getElementById('form-success');
            
            contactForm.addEventListener('submit', function(e) {
                // Prevent actual form submission for this demo
                e.preventDefault(); 
                
                // You would have your AJAX/Fetch call here
                
                // On success, show the message
                gsap.to(contactForm, {
                    duration: 0.5,
                    opacity: 0,
                    height: 0,
                    ease: "power2.in",
                    onComplete: () => {
                        contactForm.style.display = 'none';
                        formSuccess.style.display = 'block';
                        gsap.fromTo(formSuccess, 
                            { opacity: 0, y: 20 },
                            { duration: 0.7, opacity: 1, y: 0, ease: "power2.out" }
                        );
                    }
                });
            });

        });
    </script>
</body>
</html>

