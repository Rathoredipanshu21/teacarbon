<div class="fixed top-0 left-0 right-0 z-50 w-full overflow-x-hidden">
    
    <div id="top-bar" class="bg-green-700 text-white text-center text-sm shadow-md 
                            transition-all duration-300 ease-in-out
                            overflow-hidden
                            ">
       
       <div id="top-bar-content" class="py-2 px-4 
                                        max-h-0 opacity-0 md:max-h-none md:opacity-100
                                        transition-all duration-300 ease-in-out">
           A Global Sustainability Initiative by Rlabb Innovation Limited (UK) 
       </div>
       
       <div id="top-bar-handle" class="md:hidden py-1 px-4 flex justify-center items-center cursor-pointer">
            <svg class="w-6 h-6 text-white opacity-70 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M7 7l5 5 5-5"/>
              <path d="M7 11l5 5 5-5"/>
              <path d="M7 15l5 5 5-5"/>
            </svg>
       </div>
    </div>

    <div id="navbar-wrapper" class="py-4 transition-all duration-300 ease-in-out">
        
        <nav id="main-navbar" 
             class="mx-auto flex justify-between items-center 
                    w-11/12 md:w-3/4 lg:w-3/5 
                    
                    py-2 px-4 md:py-2 md:px-6 
                    
                    rounded-full 
                    transition-all duration-300 ease-in-out
                    bg-transparent text-white 
                    border border-white/30
                    shadow-lg shadow-green-700/30
                    ">

            <div class="flex items-center">
                <a href="index" class="block">
                    <img id="brand-logo-white" src="Assets/tlogo.png" alt="Green Darjeeling Logo" 
                         class="transition-all duration-300 h-14 md:h-16 w-auto">
                    
                    <img id="brand-logo-color" src="Assets/Logo1.png" alt="Green Darjeeling Logo" 
                         class="hidden transition-all duration-300 h-14 md:h-16 w-auto">
                </a>
            </div>

            <div class="hidden md:flex space-x-8">
                <a href="index" class="nav-link text-white hover:text-green-200 transition-colors duration-300">Home</a>
                <a href="projects" class="nav-link text-white hover:text-green-200 transition-colors duration-300">Projects</a>
                <a href="about" class="nav-link text-white hover:text-green-200 transition-colors duration-300">About us</a>
                <a href="contact" class="nav-link text-white hover:text-green-200 transition-colors duration-300">Contact</a>
            </div>

            <button id="remove-co2-btn" class="open-co2-modal hidden md:block bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-6 rounded-full shadow-md transition duration-300">
                Remove CO₂
            </button>
            <div class="md:hidden">
                <button id="mobile-menu-btn" class="text-white focus:outline-none transition-colors duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>
        </nav>
    </div>

    <div id="mobile-menu-overlay" 
         class="fixed top-0 left-0 w-full h-screen 
                bg-green-900 bg-opacity-95 backdrop-blur-sm 
                z-[100] hidden items-center justify-center text-center">
        
        <button id="mobile-menu-close-btn" class="absolute top-6 right-8 text-white text-5xl font-light focus:outline-none">
            &times;
        </button>

        <div class="flex flex-col space-y-8">
            <a href="index" class="text-white text-3xl font-semibold hover:text-green-200 transition-colors duration-300">Home</a>
            <a href="projects" class="text-white text-3xl font-semibold hover:text-green-200 transition-colors duration-300">Projects</a>
            <a href="about" class="text-white text-3xl font-semibold hover:text-green-200 transition-colors duration-300">About us</a>
            <a href="contact" class="text-white text-3xl font-semibold hover:text-green-200 transition-colors duration-300">Contact</a>
            
            <button class="open-co2-modal bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-8 text-xl rounded-full shadow-md mt-6 transition duration-300">
                Remove CO₂
            </button>
            </div>
    </div>
</div>

<div id="co2-modal-overlay" 
     class="fixed inset-0 w-full h-screen 
            bg-gray-900 bg-opacity-80 backdrop-blur-md 
            z-[200] hidden items-center justify-center 
            p-4 transition-opacity duration-300 ease-in-out">

    <div id="co2-modal-content" 
         class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl 
                overflow-hidden relative max-h-[90vh] overflow-y-auto"
         data-aos="fade-up" data-aos-duration="600">
        
        <button id="co2-modal-close-btn" class="absolute top-4 right-4 text-gray-400 hover:text-gray-800 transition-colors z-10">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <div class="grid grid-cols-1 md:grid-cols-2">
            
            <div class="hidden md:flex flex-col items-center justify-center 
                        bg-green-50 p-8 relative overflow-hidden">
                
                <div id="animation-container" class="relative w-full h-64 flex items-center justify-center">
                    <svg class="w-48 h-48 text-green-600 z-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M10 3c-1.31 0-2.42.8-2.83 1.9-2.3.24-4.17 2.17-4.17 4.53 0 .28.03.55.08.82-.7.07-1.36.25-1.98.53-.42.19-.77.45-1.07.76-.29.3-.54.63-.72.98-.18.35-.28.72-.28 1.1 0 .9.6 1.72 1.43 2.02.13.05.27.08.41.1l.6.08c.5.07.98.07 1.48 0 .04 0 .09-.01.13-.01.2 0 .4-.02.6-.04a5.4 5.4 0 002.5 1.15c.03.01.07.01.1.02.1.02.2.04.3.06.25.07.5.15.76.24.08.03.17.06.25.09.1.04.19.08.29.12.22.09.44.18.67.26C10 17 10 17 10 17c.02 0 .04 0 .06 0 .22-.08.44-.17.67-.26.1-.04.19-.08.29-.12.08-.03.17-.06.25-.09.26-.09.5-.17.76-.24.1-.02.2-.04.3-.06.03 0 .07-.01.1-.02a5.4 5.4 0 002.5-1.15c.2.02.4.04.6.04.04 0 .09.01.13.01.5 0 .98 0 1.48 0l.6-.08c.14-.02.28-.05.41-.1.83-.3 1.43-1.12 1.43-2.02 0-.38-.1-.75-.28-1.1-.18-.35-.43-.68-.72-.98-.3-.31-.65-.57-1.07-.76-.62-.28-1.28-.46-1.98-.53a4.5 4.5 0 00.08-.82c0-2.36-1.87-4.29-4.17-4.53C12.42 3.8 11.31 3 10 3zM9 13.11c-.24-.07-.48-.15-.7-.24-.1-.04-.2-.08-.29-.12a6.08 6.08 0 01-.5-1.2C7.38 11.4 7.2 11.23 7 11.08c-.1-.07-.19-.15-.28-.23-.2-.18-.38-.38-.54-.6-.2-.27-.37-.57-.5-.88A3.01 3.01 0 015 8.43c0-1.29 1.01-2.33 2.27-2.42.08.12.17.24.28.34.4.4 1 1 1 1 .02.02.05.04.08.07.24.23.5.43.76.65.2.17.4.34.59.52l.06.05.06.05c.1.09.19.18.28.27.2.19.4.38.58.59.2.2.38.4.55.62.1.1.2.2.28.3.2.24.38.48.52.74.07.13.13.26.19.4.05.1.1.2.14.3.08.2.15.4.2.6.02.1.03.2.04.3.01.1.01.2.01.3 0 .22-.03.44-.08.65-.03.12-.07.24-.12.35-.1.24-.2.47-.33.69-.1.17-.2.34-.32.5l-.04.05c-.1.13-.2.26-.3.39-.1.1-.2.2-.3.3a4.1 4.1 0 01-.6.54c-.1.08-.19.16-.28.23-.2.15-.4.28-.6.4-.2.12-.4.23-.6.33-.2.1-.4.18-.6.26-.1.04-.2.08-.3.11-.2.07-.4.14-.6.2-.1.03-.2.06-.3.08-.2.06-.4.1-.6.14-.05.01-.1.02-.15.03h-.04c-.05.01-.1.01-.15.02h-.03c-.05 0-.1 0-.14.01h-.03c-.05 0-.1 0-.14-.01s-.09-.01-.14-.01h-.03c-.05 0-.1 0-.14.01h-.03c-.05 0-.1 0-.15-.02h-.04c-.05-.01-.1-.02-.15-.03-.2-.04-.4-.08-.6-.14-.1-.02-.2-.05-.3-.08-.2-.06-.4-.13-.6-.2-.1-.03-.2-.07-.3-.11-.2-.08-.4-.16-.6-.26-.2-.1-.4-.21-.6-.33-.2-.12-.4-.25-.6-.4-.1-.08-.19-.16-.28-.23-.2-.16-.39-.33-.56-.52l-.04-.05c-.1-.13-.2-.26-.32-.39-.1-.1-.2-.2-.3-.3-.12-.22-.23-.45-.33-.69-.05-.11-.09-.23-.12-.35a3.6 3.6 0 01-.08-.65c0-.1.01-.2.01-.3.01-.1.02-.2.04-.3.05-.2.12-.4.2-.6.04-.1.09-.2.14-.3.06-.14.12-.27.19-.4.14-.26.32-.5.52-.74.08-.1.18-.2.28-.3.17-.22.35-.42.55-.62.18-.21.38-.4.58-.59.09-.09.18-.18.28-.27l.06-.05.06-.05c.19-.18.39-.35.59-.52.26-.22.52-.42.76-.65.03-.03.06-.05.08-.07 0 0 .6-.6 1-1 .11-.1.2-.22.28-.34.12-.1.23-.2.34-.28 0 0 .01 0 .01-.01.12-.08.23-.16.34-.23.11-.08.22-.15.32-.21.1-.06.2-.11.3-.16.1-.05.2-.09.3-.13.1-.04.19-.08.29-.11.1-.03.19-.06.29-.08.1-.02.2-.04.3-.05s.2-.02.3-.02h.02c.1 0 .2 0 .3.02s.2.03.3.05.19.04.29.08.19.07.29.11.2.09.3.13.2.1.3.16c.1.06.21.13.32.21.11.07.22.15.34.23.01.01.01.01.01.01.11.08.22.18.34.28z"/>
                    </svg>
                    
                    <span class="co2-particle absolute top-1/4 left-1/4 text-lg font-bold text-gray-500 opacity-70">CO₂</span>
                    <span class="co2-particle absolute top-1/3 right-1/4 text-sm font-bold text-gray-400 opacity-70">CO₂</span>
                    <span class="co2-particle absolute bottom-1/4 left-1/3 text-lg font-bold text-gray-500 opacity-70">CO₂</span>
                    <span class="co2-particle absolute bottom-1/3 right-1/3 text-base font-bold text-gray-400 opacity-70">CO₂</span>
                    <span class="co2-particle absolute top-1/2 left-1/2 text-lg font-bold text-gray-500 opacity-70">CO₂</span>
                    <span class="co2-particle absolute top-3/4 left-1/4 text-base font-bold text-gray-400 opacity-70">CO₂</span>
                </div>
                
                <h2 class="text-2xl font-bold text-gray-800 mt-4">Help Us Re-Green the Planet</h2>
                <p class="text-gray-600 text-center mt-2 px-6">
                    Your contribution helps plant trees, restoring ecosystems and absorbing carbon dioxide from the atmosphere.
                </p>
                <div class="flex space-x-6 mt-8 text-green-700">
                    <svg class="w-10 h-10 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>
                    <svg class="w-10 h-10 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                    <svg class="w-10 h-10 opacity-70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c.24 0 .468.02.69.058m-3.69-6.747a6.003 6.003 0 015.3-4.309m-5.3 4.309a6.003 6.003 0 00-5.3-4.309m5.3 4.309c.24 0 .468.02.69.058m-3.69-6.747A6.003 6.003 0 0112 3c1.227 0 2.367.368 3.3.99m-3.3-.99a6.003 6.003 0 00-5.3 4.309m5.3-4.309c-.24 0-.468.02-.69.058m3.69 6.747a6.003 6.003 0 01-5.3-4.309m5.3 4.309a6.003 6.003 0 005.3-4.309m-5.3 4.309c-.24 0-.468.02-.69.058m3.69 6.747a6.003 6.003 0 01-5.3 4.309M3.284 14.251a9.004 9.004 0 000 6.747m17.432-6.747a9.004 9.004 0 000 6.747m-17.432 0c.24.038.468.058.69.058m15.06 0c.222-.038.45-.058.69-.058m-16.116-6.747c.24-.038.468-.058.69-.058m15.06 0c.222.038.45.058.69.058" /></svg>
                </div>
            </div>

            <div class="p-8 md:p-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Offset Your Carbon Footprint</h2>
                <p class="text-gray-600 mb-6">Take a stand against climate change. Fill out the form to contribute.</p>
                
                <form action="submit_carbon_offset.php" method="POST" class="space-y-5">
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                            </div>
                            <input type="text" name="name" id="name" class="block w-full rounded-md border-gray-300 pl-10 py-3 text-gray-900 focus:border-green-500 focus:ring-green-500 sm:text-sm" placeholder="John Doe" required>
                        </div>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path d="M3 4a2 2 0 00-2 2v1.161l8.441 4.221a1.25 1.25 0 001.118 0L19 7.161V6a2 2 0 00-2-2H3z" /><path d="M19 8.839l-7.77 3.885a2.75 2.75 0 01-2.46 0L1 8.839V14a2 2 0 002 2h14a2 2 0 002-2V8.839z" /></svg>
                            </div>
                            <input type="email" name="email" id="email" class="block w-full rounded-md border-gray-300 pl-10 py-3 text-gray-900 focus:border-green-500 focus:ring-green-500 sm:text-sm" placeholder="you@example.com" required>
                        </div>
                    </div>

                    <div>
                        <label for="contribution" class="block text-sm font-medium text-gray-700 mb-1">I want to plant...</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M15.43 2.013a.75.75 0 00-1.06 0l-4.5 4.5a.75.75 0 001.06 1.06l3.97-3.97v10.147a.75.75 0 001.5 0V3.64l3.97 3.97a.75.75 0 001.06-1.06l-4.5-4.5zM3.75 9.75a.75.75 0 000 1.5h4.5a.75.75 0 000-1.5h-4.5zM3 12.75a.75.75 0 01.75-.75h4.5a.75.75 0 010 1.5h-4.5a.75.75 0 01-.75-.75zM3.75 15a.75.75 0 000 1.5h4.5a.75.75 0 000-1.5h-4.5z" clip-rule="evenodd" /></svg>
                            </div>
                            <select id="contribution" name="contribution" class="block w-full rounded-md border-gray-300 pl-10 py-3 text-gray-900 focus:border-green-500 focus:ring-green-500 sm:text-sm" required>
                                <option value="" disabled selected>Select your contribution</option>
                                <option value="5_trees">5 Trees</option>
                                <option value="10_trees">10 Trees</option>
                                <option value="25_trees">25 Trees (Best Value)</option>
                                <option value="50_trees">50 Trees (Forest Builder)</option>
                                <option value="custom">Custom Amount</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <button type="submit" 
                                class="w-full flex justify-center py-3 px-4 border border-transparent 
                                       rounded-full shadow-lg text-lg font-semibold text-white 
                                       bg-green-600 hover:bg-green-700 
                                       focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2
                                       transition-all duration-300 ease-in-out transform hover:scale-105">
                            Plant My Trees & Remove CO₂
                        </button>
                    </div>
                </form>

                <p class="text-xs text-gray-500 mt-6 text-center">
                    Powered by Rlabb Innovation. Your contribution is secure.
                </p>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- Your Existing AOS Init ---
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                once: true,
            });
        }

        // --- Your Existing Top Bar Logic ---
        const topBar = document.getElementById('top-bar');
        const topBarContent = document.getElementById('top-bar-content');
        const topBarHandle = document.getElementById('top-bar-handle');

        if (topBar && topBarContent && topBarHandle) {
            let isTopBarExpanded = false;

            topBar.addEventListener('click', () => {
                if (window.innerWidth < 768) { 
                    isTopBarExpanded = !isTopBarExpanded; 
                    
                    if (isTopBarExpanded) {
                        topBarHandle.classList.add('opacity-0', 'max-h-0', 'py-0');
                        topBarHandle.classList.remove('py-1');
                        topBarContent.classList.remove('max-h-0', 'opacity-0');
                        topBarContent.classList.add('max-h-40'); 
                    } else {
                        topBarHandle.classList.remove('opacity-0', 'max-h-0', 'py-0');
                        topBarHandle.classList.add('py-1');
                        topBarContent.classList.add('max-h-0', 'opacity-0');
                        topBarContent.classList.remove('max-h-40');
                    }
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) { 
                    topBarContent.classList.remove('max-h-0', 'opacity-0', 'max-h-40');
                    topBarHandle.classList.add('opacity-0', 'max-h-0', 'py-0'); 
                    topBarHandle.classList.remove('py-1');
                    isTopBarExpanded = false; 
                } else {
                    if (!isTopBarExpanded) {
                        topBarContent.classList.add('max-h-0', 'opacity-0');
                        topBarContent.classList.remove('max-h-40');
                        topBarHandle.classList.remove('opacity-0', 'max-h-0', 'py-0');
                        topBarHandle.classList.add('py-1');
                    }
                }
            });
            
            if (window.innerWidth < 768 && !isTopBarExpanded) {
                 topBarContent.classList.add('max-h-0', 'opacity-0');
                 topBarHandle.classList.remove('opacity-0', 'max-h-0', 'py-0');
                 topBarHandle.classList.add('py-1');
            } else if (window.innerWidth >= 768) {
                 topBarHandle.classList.add('opacity-0', 'max-h-0', 'py-0');
                 topBarHandle.classList.remove('py-1');
            }
        }
        // --- END of Top Bar Logic ---


        // --- Your Existing Scroll-to-Change Background Logic ---
        const navbarWrapper = document.getElementById('navbar-wrapper'); 
        const mainNavbar = document.getElementById('main-navbar'); 
        const navLinks = document.querySelectorAll('.nav-link');
        const mobileMenuBtnScroll = document.getElementById('mobile-menu-btn'); 
        const logoWhite = document.getElementById('brand-logo-white');
        const logoColor = document.getElementById('brand-logo-color');

        const handleScroll = () => {
            const scrollPosition = window.scrollY;
            const topbarHeight = topBar ? topBar.offsetHeight : 0; 

            if (scrollPosition > topbarHeight) {
                // --- APPLY "SCROLLED" STYLES ---
                navbarWrapper.classList.add('py-2');
                navbarWrapper.classList.remove('py-4');
                mainNavbar.classList.add('bg-white/95', 'backdrop-blur-sm', 'shadow-green-700/50', 'border-transparent');
                mainNavbar.classList.remove('bg-transparent', 'border-white/30', 'shadow-green-700/30');
                
                if (logoWhite && logoColor) {
                    logoWhite.classList.add('hidden');
                    logoColor.classList.remove('hidden');
                }
                
                mobileMenuBtnScroll.classList.add('text-gray-900');
                mobileMenuBtnScroll.classList.remove('text-white');

                navLinks.forEach(link => {
                    link.classList.add('text-gray-900', 'hover:text-green-700');
                    link.classList.remove('text-white', 'hover:text-green-200');
                });
                
            } else {
                // --- APPLY "TOP" STYLES ---
                navbarWrapper.classList.add('py-4');
                navbarWrapper.classList.remove('py-2');
                mainNavbar.classList.add('bg-transparent', 'border-white/30', 'shadow-green-700/30');
                mainNavbar.classList.remove('bg-white/95', 'backdrop-blur-sm', 'shadow-green-700/50', 'border-transparent');
                
                if (logoWhite && logoColor) {
                    logoWhite.classList.remove('hidden');
                    logoColor.classList.add('hidden');
                }
                
                mobileMenuBtnScroll.classList.add('text-white');
                mobileMenuBtnScroll.classList.remove('text-gray-900');

                navLinks.forEach(link => {
                    link.classList.add('text-white', 'hover:text-green-200');
                    link.classList.remove('text-gray-900', 'hover:text-green-700');
                });
            }
        };

        window.addEventListener('scroll', handleScroll);
        
        // --- Your Existing Full-Screen Menu Toggle Logic ---
        const mobileMenuToggle = document.getElementById('mobile-menu-btn');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
        const mobileMenuCloseBtn = document.getElementById('mobile-menu-close-btn');

        if (mobileMenuToggle && mobileMenuOverlay && mobileMenuCloseBtn) {
            
            mobileMenuToggle.addEventListener('click', () => {
                mobileMenuOverlay.classList.remove('hidden');
                mobileMenuOverlay.classList.add('flex'); 
            });

            mobileMenuCloseBtn.addEventListener('click', () => {
                mobileMenuOverlay.classList.add('hidden');
                mobileMenuOverlay.classList.remove('flex');
            });

        } else {
            console.error('Mobile menu elements not found. Check IDs: mobile-menu-btn, mobile-menu-overlay, mobile-menu-close-btn'); 
        }


        // --- ▼▼▼ NEW CODE ADDED ▼▼▼ ---
        // --- CO₂ Modal & GSAP Animation Logic ---
        const co2ModalOverlay = document.getElementById('co2-modal-overlay');
        const openModalBtns = document.querySelectorAll('.open-co2-modal');
        const closeModalBtn = document.getElementById('co2-modal-close-btn');
        
        // Check if GSAP is loaded
        if (typeof gsap !== 'undefined') {
            
            // Define the animation function
            const startCo2Animation = () => {
                // Set particles to random positions around the center
                gsap.set(".co2-particle", {
                    x: () => `random(-150, 150)`,
                    y: () => `random(-100, 100)`,
                    scale: 1,
                    autoAlpha: 0.7
                });

                // Animate particles to the center (0,0) where the tree is,
                // while fading out and shrinking (simulating absorption)
                gsap.to(".co2-particle", {
                    x: 0,
                    y: 0,
                    scale: 0,
                    autoAlpha: 0,
                    duration: 3,
                    stagger: 0.4,
                    repeat: -1, // Loop indefinitely
                    ease: 'power2.in',
                    delay: 0.5
                });
            };
            
            // Function to stop the animation
            const stopCo2Animation = () => {
                gsap.killTweensOf(".co2-particle");
            };
            
            // --- Modal Open/Close Event Listeners ---
            if (co2ModalOverlay && openModalBtns.length > 0 && closeModalBtn) {
                
                // Open Modal
                openModalBtns.forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault(); // Prevent default link/button behavior
                        
                        // Close the mobile menu if it's open
                        if (mobileMenuOverlay.classList.contains('flex')) {
                            mobileMenuOverlay.classList.add('hidden');
                            mobileMenuOverlay.classList.remove('flex');
                        }

                        co2ModalOverlay.classList.remove('hidden');
                        co2ModalOverlay.classList.add('flex');
                        
                        // Re-initialize AOS for the modal content if it wasn't visible on load
                        if (typeof AOS !== 'undefined') {
                             AOS.refreshHard();
                        }
                        
                        // Start the animation
                        startCo2Animation();
                    });
                });

                // Close Modal (Button)
                closeModalBtn.addEventListener('click', () => {
                    co2ModalOverlay.classList.add('hidden');
                    co2ModalOverlay.classList.remove('flex');
                    stopCo2Animation();
                });

                // Close Modal (Clicking overlay)
                co2ModalOverlay.addEventListener('click', (e) => {
                    if (e.target === co2ModalOverlay) {
                        co2ModalOverlay.classList.add('hidden');
                        co2ModalOverlay.classList.remove('flex');
                        stopCo2Animation();
                    }
                });

            } else {
                console.error('CO2 Modal elements not found. Check IDs.');
            }

        } else {
            console.warn('GSAP library not found. CO2 animations will not play.');
        }
        // --- ▲▲▲ END OF NEW CODE ▲▲▲ ---

    });
</script>