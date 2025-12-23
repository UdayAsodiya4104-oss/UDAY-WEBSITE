<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GymApp Admin</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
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
                }
            }
        }
    </script>
</head>
<body class="bg-primary text-gray-200 font-sans">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-secondary border-r border-zinc-800 flex flex-col relative z-20 shadow-2xl">
            <div class="p-6 border-b border-zinc-800">
                <a href="{{ route('home') }}" class="text-2xl font-heading font-bold text-white tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-dumbbell text-electric-blue"></i> GYM<span class="text-electric-blue">APP</span>
                </a>
            </div>

            <nav class="flex-grow p-6 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-electric-blue border-l-4 border-electric-blue' : '' }}">
                    <i class="fa-solid fa-chart-line w-5"></i>
                    <span class="font-bold uppercase tracking-wide text-sm">Dashboard</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition duration-200 {{ request()->routeIs('admin.users*') ? 'bg-gray-800 text-electric-blue border-l-4 border-electric-blue' : '' }}">
                    <i class="fa-solid fa-users w-5"></i>
                    <span class="font-bold uppercase tracking-wide text-sm">Users</span>
                </a>
                <a href="{{ route('admin.plans.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition duration-200 {{ request()->routeIs('admin.plans*') ? 'bg-gray-800 text-electric-blue border-l-4 border-electric-blue' : '' }}">
                    <i class="fa-solid fa-tags w-5"></i>
                    <span class="font-bold uppercase tracking-wide text-sm">Plans</span>
                </a>
                <a href="{{ route('admin.workout-programs.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition duration-200 {{ request()->routeIs('admin.workout-programs*') ? 'bg-gray-800 text-electric-blue border-l-4 border-electric-blue' : '' }}">
                    <i class="fa-solid fa-dumbbell w-5"></i>
                    <span class="font-bold uppercase tracking-wide text-sm">Workouts</span>
                </a>
                <a href="{{ route('admin.diet-plans.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition duration-200 {{ request()->routeIs('admin.diet-plans*') ? 'bg-gray-800 text-electric-blue border-l-4 border-electric-blue' : '' }}">
                    <i class="fa-solid fa-bowl-food w-5"></i>
                    <span class="font-bold uppercase tracking-wide text-sm">Diet Plans</span>
                </a>
                <a href="{{ route('admin.contacts') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800 hover:text-white transition duration-200 {{ request()->routeIs('admin.contacts') ? 'bg-gray-800 text-electric-blue border-l-4 border-electric-blue' : '' }}">
                    <i class="fa-solid fa-envelope w-5"></i>
                    <span class="font-bold uppercase tracking-wide text-sm">Inquiries</span>
                </a>
            </nav>

            <div class="p-6 border-t border-zinc-800">
                <a href="{{ route('logout') }}" class="flex items-center space-x-3 text-gray-500 hover:text-red-500 transition duration-200">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span class="font-bold uppercase tracking-wide text-sm">Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-grow flex flex-col overflow-hidden bg-primary relative">
             <!-- Background Texture -->
             <div class="absolute inset-0 z-0 opacity-5 pointer-events-none" style="background-image: url('https://www.transparenttextures.com/patterns/black-scales.png');"></div>

            <!-- Topbar (Mobile Trigger only mainly, simplifies layout) -->
            <header class="flex items-center justify-between p-6 bg-secondary/50 backdrop-blur-md border-b border-zinc-800 z-10">
                <h2 class="text-xl font-heading font-bold text-white uppercase tracking-wider">
                    @yield('title', 'Admin Panel')
                </h2>
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-bold text-gray-400">Welcome, {{ Auth::user()->name }}</span>
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-electric-blue to-neon-cyan flex items-center justify-center text-black font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <main class="flex-grow overflow-x-hidden overflow-y-auto p-6 z-10 relative">
                @if(session('success'))
                    <div class="bg-green-900/50 border border-green-500 text-green-300 px-4 py-3 rounded relative mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
