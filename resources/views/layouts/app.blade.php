<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shwe Gon Development Group (SGDG)') - Building Myanmar's Future</title>
    <meta name="description" content="@yield('description', 'Shwe Gon Development Group (SGDG) is a premier Myanmar engineering and development firm specializing in telecom infrastructure, fiber optics, and real estate development.')">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 antialiased">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50 backdrop-blur-sm bg-white/95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <img src="{{ asset('sgdg-logo.png') }}" alt="SGDG Logo" class="h-12 w-auto">
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-[#00A650] transition-colors font-medium {{ request()->routeIs('home') ? 'text-[#00A650] border-b-2 border-[#00A650] pb-1' : '' }}">Home</a>
                    <div class="relative group">
                        <a href="{{ route('about') }}" class="text-gray-700 hover:text-[#00A650] transition-colors font-medium {{ request()->routeIs('about') ? 'text-[#00A650] border-b-2 border-[#00A650] pb-1' : '' }}">About Us</a>
                    </div>
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-[#00A650] transition-colors font-medium flex items-center">
                            Products & Services
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div class="absolute top-full left-0 mt-2 w-64 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-200">
                            <div class="py-2">
                                <a href="{{ route('home') }}#telecom-infrastructure" class="block px-4 py-2 text-gray-700 hover:bg-[#00A650]/10 hover:text-[#00A650] transition-colors">Telecom Infrastructure</a>
                                <a href="{{ route('home') }}#network-maintenance" class="block px-4 py-2 text-gray-700 hover:bg-[#00A650]/10 hover:text-[#00A650] transition-colors">Network Maintenance</a>
                                <a href="{{ route('home') }}#critical-connectivity" class="block px-4 py-2 text-gray-700 hover:bg-[#00A650]/10 hover:text-[#00A650] transition-colors">Mission-Critical Connectivity</a>
                                <a href="{{ route('about') }}#services" class="block px-4 py-2 text-gray-700 hover:bg-[#00A650]/10 hover:text-[#00A650] transition-colors">EPC & Solution Services</a>
                            </div>
                        </div>
                    </div>
                    <!-- {{ route('news.index') }} -->
                    <a href="#" class="text-gray-700 hover:text-[#00A650] transition-colors font-medium {{ request()->routeIs('news.*') ? 'text-[#00A650] border-b-2 border-[#00A650] pb-1' : '' }}">News</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-[#00A650] transition-colors font-medium {{ request()->routeIs('contact') ? 'text-[#00A650] border-b-2 border-[#00A650] pb-1' : '' }}">Contact Us</a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" id="mobile-menu-button" class="text-gray-700 hover:text-[#00A650] focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-4 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-gray-700 hover:bg-[#00A650]/10 rounded-md {{ request()->routeIs('home') ? 'bg-[#00A650]/10 text-[#00A650]' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-gray-700 hover:bg-[#00A650]/10 rounded-md {{ request()->routeIs('about') ? 'bg-[#00A650]/10 text-[#00A650]' : '' }}">About Us</a>
                <a href="{{ route('home') }}#telecom-infrastructure" class="block px-3 py-2 text-gray-700 hover:bg-[#00A650]/10 rounded-md">Telecom Infrastructure</a>
                <a href="{{ route('home') }}#network-maintenance" class="block px-3 py-2 text-gray-700 hover:bg-[#00A650]/10 rounded-md">Network Maintenance</a>
                <a href="{{ route('news.index') }}" class="block px-3 py-2 text-gray-700 hover:bg-[#00A650]/10 rounded-md {{ request()->routeIs('news.*') ? 'bg-[#00A650]/10 text-[#00A650]' : '' }}">News</a>
                <a href="{{ route('contact') }}" class="block px-3 py-2 text-gray-700 hover:bg-[#00A650]/10 rounded-md {{ request()->routeIs('contact') ? 'bg-[#00A650]/10 text-[#00A650]' : '' }}">Contact Us</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <img src="{{ asset('sgdg-logo.png') }}" alt="SGDG Logo" class="h-12 w-auto">
                    </div>
                    <p class="text-gray-400 text-sm mb-4 max-w-md">
                        Building Myanmar's Digital & Physical Foundations. A premier Myanmar engineering and development firm specializing in telecom infrastructure, fiber optics, and real estate development.
                    </p>
                    <div class="flex items-center space-x-4 text-sm text-gray-400">
                        <a href="tel:+951654871" class="hover:text-[#00A650] transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            +95 1 654871~75
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold mb-4 text-lg">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-[#00A650] transition-colors">Home</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-[#00A650] transition-colors">About Us</a></li>
                        <li><a href="{{ route('about') }}#services" class="text-gray-400 hover:text-[#00A650] transition-colors">Services</a></li>
                        <li><a href="{{ route('news.index') }}" class="text-gray-400 hover:text-[#00A650] transition-colors">News</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-[#00A650] transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-4 text-lg">Contact</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li class="flex items-start">
                            <svg class="w-4 h-4 mr-2 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Building 16, #3-01<br>Myanmar ICT Park<br>Hlaing Township, Yangon</span>
                        </li>
                        <li class="flex items-center mt-3">
                            <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            +95 1 654871~75
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Fax: +95 1 654870
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                    <p>&copy; {{ date('Y') }} Shwe Gon Development Group Co., Ltd. All rights reserved.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="hover:text-[#00A650] transition-colors">Privacy Policy</a>
                        <a href="#" class="hover:text-[#00A650] transition-colors">Terms of Service</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        const offset = 80; // Account for sticky header
                        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - offset;
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                        // Close mobile menu if open
                        const mobileMenu = document.getElementById('mobile-menu');
                        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                            mobileMenu.classList.add('hidden');
                        }
                    }
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
