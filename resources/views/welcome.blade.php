<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Dento Career Hub - Dental Recruitment & Career Growth</title>

        <!-- Favicon -->
        <link rel="icon" type="image/jpeg" href="{{ asset('assets/logo.jpg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://unpkg.com/lucide@latest"></script>
        
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            accent: '#48e0e5',
                            main: '#22314e',
                        },
                        fontFamily: {
                            sans: ['Instrument Sans', 'sans-serif'],
                        },
                    }
                }
            }
        </script>

        <style>
            .fade-in {
                animation: fadeIn 1s ease-out forwards;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .glass {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
        </style>
    </head>
    <body class="antialiased bg-white text-main overflow-x-hidden">
        
        <!-- Navigation -->
        <nav class="fixed top-0 w-full z-50 glass transition-all duration-300">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('assets/logo.jpg') }}" alt="Dento Logo" class="h-10 w-auto rounded-lg">
                    <span class="font-bold text-xl tracking-tight">Dento</span>
                </div>
                <div class="hidden md:flex items-center gap-8 font-medium">
                    <a href="#about" class="hover:text-accent transition-colors">About</a>
                    <a href="#why" class="hover:text-accent transition-colors">Why Us</a>
                    <a href="#download" class="hover:text-accent transition-colors">App</a>
                    <a href="#contact" class="px-5 py-2.5 bg-main text-white rounded-full hover:bg-opacity-90 transition-all">Contact Us</a>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden">
            <div class="absolute inset-0 -z-10">
                <div class="absolute top-0 left-1/4 w-96 h-96 bg-accent/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-main/5 rounded-full blur-3xl"></div>
            </div>
            
            <div class="max-w-4xl mx-auto px-6 text-center fade-in">
                <img src="{{ asset('assets/logo.jpg') }}" alt="Dento Career Hub" class="h-40 w-auto mx-auto mb-8 rounded-3xl shadow-xl">
                <h1 class="text-5xl md:text-7xl font-bold mb-6 tracking-tight">
                    Dento <span class="text-accent">Career Hub</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-500 font-medium max-w-2xl mx-auto leading-relaxed">
                    Connecting dental professionals with the right career opportunities through a trusted network.
                </p>
                <div class="mt-10 flex flex-wrap justify-center gap-4">
                    <a href="#download" class="px-8 py-4 bg-main text-white rounded-full font-bold text-lg hover:scale-105 transition-transform shadow-lg">
                        Get Started
                    </a>
                    <a href="#about" class="px-8 py-4 border-2 border-main text-main rounded-full font-bold text-lg hover:bg-main hover:text-white transition-all">
                        Learn More
                    </a>
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="about" class="py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid md:grid-cols-2 gap-16 items-center">
                    <div class="space-y-6">
                        <h2 class="text-accent font-bold tracking-widest uppercase text-sm">About Us</h2>
                        <h3 class="text-4xl font-bold leading-tight">Empowering Dental Professionals</h3>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            Dento Career Hub connects dental professionals with the right career opportunities through a trusted network of recruitment partners.
                        </p>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            Supporting long-term career growth and measurable success within the dental industry.
                        </p>
                    </div>
                    <div class="relative">
                        <div class="aspect-square bg-accent/20 rounded-2xl rotate-3 absolute inset-0"></div>
                        <div class="aspect-square bg-main rounded-2xl -rotate-3 relative flex items-center justify-center p-12">
                            <i data-lucide="award" class="w-32 h-32 text-accent"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Choose Dento -->
        <section id="why" class="py-24">
            <div class="max-w-7xl mx-auto px-6 text-center">
                <h2 class="text-4xl font-bold mb-16">Why Choose Dento</h2>
                <div class="grid md:grid-cols-3 gap-12">
                    <div class="p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-shadow bg-white">
                        <div class="w-16 h-16 bg-accent/10 rounded-xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="users" class="text-accent w-8 h-8"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-4">Trusted Network</h4>
                        <p class="text-gray-500">Access a curated network of top-tier dental practices and recruitment partners.</p>
                    </div>
                    <div class="p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-shadow bg-white">
                        <div class="w-16 h-16 bg-accent/10 rounded-xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="trending-up" class="text-accent w-8 h-8"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-4">Career Growth</h4>
                        <p class="text-gray-500">We don't just find jobs; we support your long-term professional development.</p>
                    </div>
                    <div class="p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition-shadow bg-white">
                        <div class="w-16 h-16 bg-accent/10 rounded-xl flex items-center justify-center mx-auto mb-6">
                            <i data-lucide="zap" class="text-accent w-8 h-8"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-4">Seamless Experience</h4>
                        <p class="text-gray-500">Modern tools and dedicated support to make your job search effortless.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Download Section -->
        <section id="download" class="py-24 bg-main text-white overflow-hidden relative">
            <div class="max-w-7xl mx-auto px-6 text-center relative z-10">
                <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to elevate your career?</h2>
                <p class="text-xl text-gray-300 mb-12 max-w-2xl mx-auto">
                    Our mobile app is coming soon. Join the waitlist and be the first to know when we launch.
                </p>
                <div class="flex flex-wrap justify-center gap-6">
                    <!-- iOS Button -->
                    <div class="group relative">
                        <div class="absolute -top-3 -right-3 bg-accent text-main text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-tighter">Coming Soon</div>
                        <button class="flex items-center gap-3 px-8 py-4 bg-white/10 border border-white/20 rounded-2xl opacity-70 cursor-not-allowed">
                            <i data-lucide="apple" class="w-8 h-8"></i>
                            <div class="text-left">
                                <p class="text-xs uppercase opacity-60">Download on the</p>
                                <p class="text-lg font-bold">App Store</p>
                            </div>
                        </button>
                    </div>
                    <!-- Android Button -->
                    <div class="group relative">
                        <div class="absolute -top-3 -right-3 bg-accent text-main text-[10px] font-bold px-2 py-1 rounded-full uppercase tracking-tighter">Coming Soon</div>
                        <button class="flex items-center gap-3 px-8 py-4 bg-white/10 border border-white/20 rounded-2xl opacity-70 cursor-not-allowed">
                            <i data-lucide="play" class="w-8 h-8"></i>
                            <div class="text-left">
                                <p class="text-xs uppercase opacity-60">Get it on</p>
                                <p class="text-lg font-bold">Google Play</p>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact & Footer -->
        <footer id="contact" class="py-24 bg-white border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid md:grid-cols-4 gap-12">
                    <div class="col-span-2">
                        <div class="flex items-center gap-3 mb-6">
                            <img src="{{ asset('assets/logo.jpg') }}" alt="Dento Logo" class="h-12 w-auto rounded-xl">
                            <span class="font-bold text-2xl tracking-tight">Dento</span>
                        </div>
                        <p class="text-gray-500 max-w-sm mb-8">
                            The premier career hub for dental professionals in Egypt and beyond.
                        </p>
                        <div class="flex gap-4">
                            <a href="https://www.facebook.com/share/1CgNeDfwbV/?mibextid=wwXIfr" target="_blank" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-accent hover:text-white transition-all">
                                <i data-lucide="facebook" class="w-5 h-5"></i>
                            </a>
                            <a href="https://www.instagram.com/dentocareerhub?igsh=cGp0YzB5aWljMHh3" target="_blank" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-accent hover:text-white transition-all">
                                <i data-lucide="instagram" class="w-5 h-5"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <h5 class="font-bold mb-6 text-lg">Contact Us</h5>
                        <ul class="space-y-4">
                            <li class="flex items-center gap-3 text-gray-500">
                                <i data-lucide="mail" class="w-5 h-5 text-accent"></i>
                                <a href="mailto:dento.career@gmail.com" class="hover:text-accent transition-colors">dento.career@gmail.com</a>
                            </li>
                            <li class="flex items-center gap-3 text-gray-500">
                                <i data-lucide="phone" class="w-5 h-5 text-accent"></i>
                                <a href="tel:01092170187" class="hover:text-accent transition-colors">01092170187</a>
                            </li>
                            <li class="flex items-center gap-3 text-gray-500">
                                <i data-lucide="map-pin" class="w-5 h-5 text-accent"></i>
                                <span>Egypt</span>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h5 class="font-bold mb-6 text-lg">Quick Links</h5>
                        <ul class="space-y-4 text-gray-500">
                            <li><a href="#about" class="hover:text-accent transition-colors">About Us</a></li>
                            <li><a href="#why" class="hover:text-accent transition-colors">Why Choose Dento</a></li>
                            <li><a href="#download" class="hover:text-accent transition-colors">Mobile App</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-20 pt-8 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6 text-gray-400 text-sm">
                    <div>
                        &copy; {{ date('Y') }} Dento Career Hub. All rights reserved.
                    </div>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/powered_by.jpeg') }}" alt="Powered by Jobuvation" class="h-20 w-auto rounded-lg opacity-80 hover:opacity-100 transition-opacity">
                    </div>
                </div>
            </div>
        </footer>

        <script>
            // Initialize Lucide icons
            lucide.createIcons();

            // Navbar scroll effect
            window.addEventListener('scroll', () => {
                const nav = document.querySelector('nav');
                if (window.scrollY > 50) {
                    nav.classList.add('shadow-md');
                    nav.classList.remove('h-20');
                    nav.classList.add('h-16');
                } else {
                    nav.classList.remove('shadow-md');
                    nav.classList.add('h-20');
                    nav.classList.remove('h-16');
                }
            });
        </script>
    </body>
</html>

