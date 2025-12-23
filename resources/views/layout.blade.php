<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymApp - Push Beyond Limits</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS & Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#000000',
                        secondary: '#1a1a1a',
                        charcoal: '#2a2a2a',
                        'electric-blue': '#00D9FF',
                        'neon-cyan': '#00FFFF',
                        accent: '#00D9FF',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Oswald', 'sans-serif'],
                    },
                    borderRadius: {
                        'btn': '12px',
                        'card': '20px',
                        'input': '12px',
                    },
                    boxShadow: {
                        'glow-blue': '0 0 20px rgba(0, 217, 255, 0.5)',
                        'glow-cyan': '0 0 20px rgba(0, 255, 255, 0.5)',
                        'glow-blue-lg': '0 0 40px rgba(0, 217, 255, 0.6)',
                        'soft': '0 4px 20px rgba(0, 0, 0, 0.3)',
                    },
                    backdropBlur: {
                        xs: '2px',
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Oswald', sans-serif; }
        
        /* Glassmorphism effect */
        .glass {
            background: rgba(26, 26, 26, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 217, 255, 0.2);
            border-radius: 16px;
        }
        
        .glass-card {
            background: rgba(42, 42, 42, 0.6);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 217, 255, 0.3);
            border-radius: 20px;
        }
        
        /* Glowing border animation */
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(0, 217, 255, 0.5); }
            50% { box-shadow: 0 0 30px rgba(0, 255, 255, 0.8); }
        }
        
        .glow-border {
            animation: glow 2s ease-in-out infinite;
        }
        
        /* Smooth hover transitions */
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0, 217, 255, 0.3);
        }
        
        /* Button styles - Modern rounded corners */
        button, .btn, a[class*="bg-"], a[class*="border-"] {
            border-radius: 12px !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Input styles */
        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="password"],
        textarea,
        select {
            border-radius: 12px !important;
            transition: all 0.3s ease;
        }
        
        /* Card styles */
        .card, [class*="glass"], [class*="bg-secondary"], [class*="bg-zinc"] {
            border-radius: 20px !important;
        }
        
        /* Minimal design improvements */
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Remove square corners from all elements */
        .rounded-none {
            border-radius: 12px !important;
        }
        
        /* Table cells rounded */
        table {
            border-collapse: separate;
            border-spacing: 0;
        }
        
        table thead th:first-child {
            border-top-left-radius: 12px;
        }
        
        table thead th:last-child {
            border-top-right-radius: 12px;
        }
        
        table tbody tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }
        
        table tbody tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }
    </style>
</head>
<body class="bg-primary text-gray-200 flex flex-col min-h-screen">
    
    <!-- Sticky Navbar -->
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-transparent py-4">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-3xl font-heading font-bold text-white tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-dumbbell text-accent"></i> GYM<span class="text-accent">APP</span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 {{ request()->routeIs('home') ? 'text-accent' : 'text-gray-300' }}">Home</a>
                    <a href="{{ route('services') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 {{ request()->routeIs('services') ? 'text-accent' : 'text-gray-300' }}">Services</a>
                    <a href="{{ route('about') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 {{ request()->routeIs('about') ? 'text-accent' : 'text-gray-300' }}">About</a>
                    <a href="{{ route('plans') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 {{ request()->routeIs('plans') ? 'text-accent' : 'text-gray-300' }}">Plans</a>
                    <a href="{{ route('contact') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 {{ request()->routeIs('contact') ? 'text-accent' : 'text-gray-300' }}">Contact</a>

                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 text-blue-400">Admin</a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 text-gray-300">Dashboard</a>
                        @endif
                        <span class="text-gray-400 text-sm font-medium">|</span>
                        <span class="text-gray-300 text-sm font-bold uppercase">{{ Auth::user()->name }}</span>
                        <a href="{{ route('logout') }}" class="px-5 py-2 bg-transparent border border-gray-500 hover:border-accent hover:text-accent text-white font-heading font-bold uppercase text-sm tracking-widest transition duration-300 rounded-xl">Logout</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold uppercase tracking-widest hover:text-accent transition duration-300 text-gray-300">Login</a>
                        <a href="{{ route('register') }}" class="px-6 py-2 bg-accent text-black font-heading font-bold uppercase text-sm tracking-widest hover:bg-white transition duration-300 rounded-xl">Join Now</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden text-2xl text-white">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20"> <!-- Added padding-top to account for fixed navbar -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-6 mt-4">
                <div class="bg-green-900/50 border border-green-500 text-green-300 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-7xl mx-auto px-6 mt-4">
                <div class="bg-red-900/50 border border-red-500 text-red-300 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-secondary text-gray-400 py-12 mt-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <a href="#" class="text-2xl font-heading font-bold text-white tracking-wider flex items-center gap-2 mb-4">
                    <i class="fa-solid fa-dumbbell text-accent"></i> GYM<span class="text-accent">APP</span>
                </a>
                <p class="text-sm leading-relaxed">Pushing limits, breaking barriers. Join the elite fitness revolution today.</p>
            </div>
            <div>
                <h4 class="text-white font-heading font-bold uppercase tracking-widest mb-4">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-accent transition">Home</a></li>
                    <li><a href="{{ route('features') }}" class="hover:text-accent transition">Features</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-accent transition">About Us</a></li>
                    <li><a href="{{ route('plans') }}" class="hover:text-accent transition">Membership Plans</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-accent transition">Contact Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-heading font-bold uppercase tracking-widest mb-4">Support</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-accent transition">FAQ</a></li>
                    <li><a href="#" class="hover:text-accent transition">Terms of Service</a></li>
                    <li><a href="#" class="hover:text-accent transition">Privacy Policy</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-heading font-bold uppercase tracking-widest mb-4">Connect</h4>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-accent hover:text-black transition duration-300"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-accent hover:text-black transition duration-300"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-accent hover:text-black transition duration-300"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <div class="text-center mt-12 pt-8 border-t border-gray-800 text-xs text-gray-600">
            &copy; {{ date('Y') }} GymApp. All rights reserved.
        </div>
    </footer>

    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.remove('bg-transparent', 'py-4');
                navbar.classList.add('bg-primary/95', 'backdrop-blur-sm', 'py-2', 'shadow-lg');
            } else {
                navbar.classList.add('bg-transparent', 'py-4');
                navbar.classList.remove('bg-primary/95', 'backdrop-blur-sm', 'py-2', 'shadow-lg');
            }
        });
    </script>
</body>
</html>
