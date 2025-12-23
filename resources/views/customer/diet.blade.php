@extends('layout')

@section('content')
<!-- Page Header -->
<div class="relative py-16 bg-zinc-900 border-b border-zinc-800">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-4xl font-heading font-bold text-white uppercase tracking-wider mb-2">My <span class="text-accent">Diet Plan</span></h1>
        <p class="text-gray-400">Personalized nutrition guide based on your <strong class="text-white">{{ $user->plan->name }}</strong> subscription.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Sidebar Navigation -->
        <div class="md:col-span-1">
            <div class="glass-card p-6 rounded-xl shadow-lg sticky top-24">
                <div class="flex items-center space-x-4 mb-8">
                    <div class="w-16 h-16 rounded-full bg-accent flex items-center justify-center text-3xl font-heading font-bold text-black">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-lg">{{ $user->name }}</h3>
                        <p class="text-gray-500 text-sm">{{ $user->email }}</p>
                    </div>
                </div>

                <nav class="space-y-2">
                    <a href="{{ route('customer.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-gray-800/50 hover:text-white transition duration-200">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('customer.diet') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-electric-blue bg-electric-blue/10 border-l-4 border-electric-blue font-bold uppercase tracking-wide text-sm transition duration-200">
                        <i class="fa-solid fa-utensils w-5"></i>
                        <span>My Diet Plan</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="md:col-span-2">
            <div class="glass-card p-8 rounded-xl shadow-lg">
                <div class="flex items-center space-x-4 mb-8 border-b border-zinc-800 pb-6">
                    <div class="w-16 h-16 bg-zinc-900 rounded-full flex items-center justify-center text-accent text-3xl">
                        <i class="fa-solid fa-carrot"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-heading font-bold text-white uppercase tracking-wider">Nutrition Guidelines</h2>
                        <p class="text-gray-500 text-sm">Follow this plan for optimal results.</p>
                    </div>
                </div>
                
                @php
                    $lines = explode("\n", $dietContent);
                    $planTitle = "";
                    $meals = [];
                    foreach($lines as $line) {
                        $line = trim($line);
                        if(empty($line)) continue;
                        
                        if(str_starts_with($line, '-')) {
                            // It's a list item (Meal)
                            $parts = explode(':', substr($line, 1), 2);
                            if(count($parts) == 2) {
                                $meals[] = ['name' => trim($parts[0]), 'description' => trim($parts[1])];
                            } else {
                                $meals[] = ['name' => 'Note', 'description' => trim(substr($line, 1))];
                            }
                        } else {
                            // It's likely the title or intro
                            if(empty($planTitle)) $planTitle = $line;
                        }
                    }
                @endphp

                <div class="mb-6 flex justify-between items-center">
                    <h3 class="text-xl font-heading font-bold text-accent uppercase tracking-wider">{{ $planTitle ?: 'Your Plan' }}</h3>
                    <button onclick="window.print()" class="bg-white text-black px-4 py-2 rounded-xl font-bold uppercase text-xs tracking-widest hover:bg-gray-200 transition duration-300 print:hidden">
                        <i class="fa-solid fa-print mr-2"></i> Print Plan
                    </button>
                </div>

                <div class="overflow-hidden border-2 border-gray-800 rounded-xl print:border-black">
                    <table class="min-w-full text-left text-sm print:text-black">
                        <thead class="bg-zinc-900 text-gray-400 print:bg-gray-200 print:text-black">
                            <tr>
                                <th class="px-6 py-3 font-bold uppercase tracking-wider">Meal / Time</th>
                                <th class="px-6 py-3 font-bold uppercase tracking-wider">Recommended Food</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-700 print:divide-gray-300">
                            @foreach($meals as $meal)
                            <tr class="hover:bg-zinc-800/50 print:hover:bg-transparent">
                                <td class="px-6 py-4 font-bold text-white whitespace-nowrap print:text-black">{{ $meal['name'] }}</td>
                                <td class="px-6 py-4 text-gray-300 print:text-black">{{ $meal['description'] }}</td>
                            </tr>
                            @endforeach
                            @if(empty($meals))
                            <tr>
                                <td colspan="2" class="px-6 py-4 text-gray-500 italic">No specific structure found. See raw content below.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if(empty($meals))
                <div class="mt-6 p-4 bg-zinc-900 rounded border-2 border-gray-800">
                    <p class="text-gray-300 whitespace-pre-line">{{ $dietContent }}</p>
                </div>
                @endif
                
                <!-- Print Specific Styles -->
                <style>
                    @media print {
                        body * {
                            visibility: hidden;
                        }
                        .max-w-7xl, .max-w-7xl * {
                            visibility: visible;
                        }
                        .max-w-7xl {
                            position: absolute;
                            left: 0;
                            top: 0;
                            width: 100%;
                            margin: 0;
                            padding: 20px;
                        }
                        .bg-secondary {
                            background: white !important;
                            border: 1px solid #ccc !important;
                            color: black !important;
                            box-shadow: none !important;
                        }
                        .text-white, .text-gray-300, .text-gray-400, .text-gray-500 {
                            color: black !important;
                        }
                        .text-accent {
                            color: black !important;
                            text-decoration: underline;
                        }
                        .bg-zinc-900, .bg-zinc-800 {
                            background: transparent !important;
                        }
                        /* Hide sidebar and header elements */
                        .md\:col-span-1, .fa-print { 
                            display: none !important; 
                        }
                        .md\:col-span-2 {
                            width: 100% !important;
                            grid-column: span 3 / span 3 !important;
                        }
                    }
                </style>
            </div>
        </div>
    </div>
</div>
@endsection
