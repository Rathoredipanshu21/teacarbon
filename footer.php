<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Component</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <script>
        // Custom Tailwind configuration to add our theme colors
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'manrope': ['Manrope', 'sans-serif'],
                    },
                    colors: {
                        'forest-deep': '#0d2a1a',
                        'forest-medium': '#1a472a',
                        'accent-bright': '#22c55e',
                        'accent-light': '#f0fdf4',
                    }
                }
            }
        }
    </script>
    <style>
        /* Base styling */
        body {
            font-family: 'Manrope', 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
    </style>
</head>
<body class="bg-white">

    <footer class="bg-forest-deep text-gray-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                
                <div>
                    <a href="#" class="flex items-center space-x-2">
                        <svg class="h-8 w-8 text-accent-bright" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L14.121 14.121a3 3 0 0 1-4.242 0L5.636 9.879a3 3 0 0 1 0-4.242l4.243-4.243a3 3 0 0 1 4.242 0l4.243 4.243a3 3 0 0 1 0 4.242l-4.243 4.243zM14.121 14.121L14.121 14.121a3 3 0 0 1-4.242 0L5.636 9.879a3 3 0 0 1 0-4.242l4.243-4.243a3 3 0 0 1 4.242 0l4.243 4.243a3 3 0 0 1 0 4.242l-4.243 4.243zM11 5v6M11 11l-3 3M11 11l3 3" />
                        </svg>
                        <span class="font-bold text-xl text-white">Project Green Darjeeling</span>
                    </a>
                    
                    <p class="mt-4 text-sm leading-relaxed">
                        A climate-tech mission by RLABB INNOVATION LIMITED to create a carbon-neutral tea ecosystem through science, data, and community empowerment.
                    </p>
                    
                    <div class="flex space-x-5 mt-6">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300" aria-label="Facebook">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.294h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"></path></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300" aria-label="Twitter">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"></path></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300" aria-label="LinkedIn">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"></path></svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300" aria-label="Instagram">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4s1.791-4 4-4 4 1.79 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path></svg>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold tracking-wider uppercase">Quick Links</h3>
                    <ul class="mt-4 space-y-3">
                        <li><a href="#about" class="hover:text-white transition-colors duration-300">About Us</a></li>
                        <li><a href="#technology" class="hover:text-white transition-colors duration-300">Our Technology</a></li>
                        <li><a href="#impact" class="hover:text-white transition-colors duration-3Unpublished, 300">Impact</a></li>
                        <li><a href="#collaborate" class="hover:text-white transition-colors duration-300">Collaborate</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-300">Investor Enquiries</a></li>
                        <li><a href="#" class="hover:text-white transition-colors duration-300">Get Involved</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-white font-semibold tracking-wider uppercase">Get in Touch</h3>
                    <ul class="mt-4 space-y-4">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-accent-bright flex-shrink-0 mt-1 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>128 City Road, London, United Kingdom, EC1V 2NX</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 text-accent-bright flex-shrink-0 mt-1 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <a href="mailto:info@rlabbinnovation.uk" class="hover:text-white transition-colors duration-300">info@rlabbinnovation.uk</a>
                        </li>
                        <li class="flex items-start">
                             <svg class="w-5 h-5 text-accent-bright flex-shrink-0 mt-1 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <a href="tel:+442012345678" class="hover:text-white transition-colors duration-300">+447723554192     </a>
                        </li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-semibold tracking-wider uppercase">Join Our Newsletter</h3>
                    <p class="mt-4 text-sm">
                        Get the latest updates on our environmental impact, technology, and community initiatives.
                    </p>
                    <form class="mt-4 flex flex-col sm:flex-row">
                        <label for="footer-email" class="sr-only">Email address</label>
                        <input 
                            type="email" 
                            name="email-address" 
                            id="footer-email" 
                            autocomplete="email" 
                            required 
                            class="w-full px-4 py-2.5 rounded-md text-gray-900 border-gray-300 focus:outline-none focus:ring-2 focus:ring-accent-bright" 
                            placeholder="Enter your email"
                        >
                        <button 
                            type="submit" 
                            class="mt-3 sm:mt-0 sm:ml-2 sm:flex-shrink-0 bg-accent-bright text-white px-5 py-2.5 rounded-md font-semibold hover:bg-green-600 transition-colors duration-300 flex justify-center items-center"
                            aria-label="Subscribe"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </form>
                </div>

            </div>
            
            <div class="border-t border-white/10 mt-16 pt-8 text-center">
                <p class="text-sm text-gray-400">
                    © 2025 RLABB INNOVATION LIMITED. All Rights Reserved.
                </p>
                <p class="text-sm text-gray-400 mt-1">
                    Company Number: 16725908
                </p>
                <p class="text-xs text-gray-500 mt-2">
                    Powered by Innovation. Sustained by Nature.
                </p>
            </div>
            
        </div>
    </footer>
    </body>
</html>