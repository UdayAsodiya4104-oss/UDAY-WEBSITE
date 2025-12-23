@extends('layout')

@section('content')
<section class="min-h-screen grid grid-cols-1 md:grid-cols-2">
    <!-- Image Side (Left) -->
    <div class="relative hidden md:block">
        <img src="https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?q=80&w=2069&auto=format&fit=crop" alt="Gym Motivation" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
            <div class="text-center p-12">
                <h2 class="text-5xl font-heading font-bold text-white uppercase tracking-wider mb-4">Welcome Back</h2>
                <p class="text-gray-300 text-lg">Ready to crush another session? Log in to access your plans.</p>
            </div>
        </div>
    </div>

    <!-- Form Side (Right) -->
    <div class="flex items-center justify-center bg-zinc-900 px-6 py-20">
        <div class="w-full max-w-md">
            <h2 class="text-4xl font-heading font-bold text-white uppercase tracking-widest mb-8 text-center">Member <span class="text-accent">Login</span></h2>
            
            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" name="email" id="email" class="w-full bg-black border-2 border-gray-800 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:border-accent transition duration-300 placeholder-zinc-600" placeholder="you@example.com" required>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" id="password" class="w-full bg-black border-2 border-gray-800 text-white pl-10 pr-4 py-3 rounded-xl focus:outline-none focus:border-accent transition duration-300 placeholder-zinc-600" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-accent text-black font-heading font-bold uppercase text-lg tracking-widest py-4 hover:bg-white transition duration-300 rounded-xl">
                    Log In
                </button>
            </form>

            <div class="mt-8 text-center border-t border-zinc-800 pt-6">
                <p class="text-gray-400">Don't have an account? <a href="{{ route('register') }}" class="text-accent font-bold hover:text-white transition uppercase tracking-wide">Join Now</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
