<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale-1.0">
    <title>Community Empowerment Section</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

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
    </style>
</head>
<body class="bg-white">

    <section class="home-community-container bg-gray-50 text-gray-900 py-24 sm:py-32 overflow-hidden">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                
                <div class="lg:col-span-5" 
                     data-aos="fade-right" 
                     data-aos-duration="1000"
                     data-aos-easing="ease-in-out">
                    
                    <h2 class="text-4xl font-black text-gray-900 sm:text-5xl">
                        Sustainability Begins with People
                    </h2>
                    <p class="mt-8 text-lg leading-8 text-gray-700">
                        At the heart of Project Green Darjeeling are its farmers, workers, and local communities.
                    </p>
                    <p class="mt-6 text-lg leading-8 text-gray-700">
                        Through training, green skill development, and women-led cooperative programs, we ensure that the path to climate sustainability is also socially inclusive and economically empowering.
                    </p>
                    
                    <div class="mt-12">
                        <a href="#" 
                           class="inline-block rounded-md bg-green-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg transition-all duration-300 hover:bg-green-700 hover:shadow-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600 transform hover:-translate-y-0.5">
                            Support Local Initiatives &rarr;
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-7 relative h-96 lg:h-[600px]">
                    
                    <img 
                        src="https://plus.unsplash.com/premium_photo-1723874462909-99abb7ff12d3?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8dGVhJTIwZmFybWVyfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" 
                        alt="Darjeeling farmer"
                        class="absolute top-0 left-0 w-3/4 h-3/4 object-cover rounded-2xl shadow-xl"
                        data-aos="fade-left"
                        data-aos-duration="1000">

                    <img 
                        src="https://images.unsplash.com/photo-1701523968091-6fc551719db2?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fHRlYSUyMGZhcm1lcnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" 
                        alt="Women-led cooperative"
                        class="absolute bottom-0 right-0 w-2/3 h-2/3 object-cover rounded-2xl shadow-2xl border-4 border-gray-50"
                        data-aos="fade-up"
                        data-aos-duration="1000"
                        data-aos-delay="300"> </div>

            </div>
        </div>
    </section>
    <script>
        // *** INITIALIZE AOS ***
        // This line finds all elements with 'data-aos' and makes them animate!
        AOS.init({
            once: true, // Only animate once per page load
            disable: 'phone', // You can disable it on phones if you want
            duration: 800, // Default duration of 800ms
        });
    </script>

</body>
</html>