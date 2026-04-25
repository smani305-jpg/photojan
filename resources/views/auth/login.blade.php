<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | PhotoJan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 antialiased overflow-x-hidden">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Left Side: Luxury Visuals -->
        <div class="hidden lg:flex lg:w-3/5 bg-gray-900 relative items-center justify-center overflow-hidden">
            <!-- Background Image with Overlay -->
            <img src="https://images.unsplash.com/photo-1542038784456-1ea8e935640e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=90" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-tr from-indigo-900/60 via-transparent to-rose-500/20"></div>

            <!-- Content Card -->
            <div class="relative z-10 max-w-xl px-12 text-center">
                <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 mb-8">
                    <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                    <span class="text-white text-[10px] font-black uppercase tracking-[0.3em]">Join the Elite</span>
                </div>
                <h1 class="text-6xl font-black text-white tracking-tighter leading-[1.1] mb-6">
                    Where Every <span class="text-indigo-400 italic">Frame</span> Tells a Story.
                </h1>
                <p class="text-white/70 text-xl font-medium leading-relaxed max-w-md mx-auto">
                    The premium destination for India's most talented photographers and visionary clients.
                </p>
            </div>

            <!-- Floating Decoration -->
            <div class="absolute bottom-12 left-12">
                <div class="flex items-center space-x-4 p-4 rounded-3xl bg-white/10 backdrop-blur-xl border border-white/20">
                    <div class="flex -space-x-3">
                        @foreach([1,2,3,4] as $i)
                            <img src="https://ui-avatars.com/api/?name=User+{{ $i }}&background=random" class="w-8 h-8 rounded-full border-2 border-white/20">
                        @endforeach
                    </div>
                    <p class="text-white text-[10px] font-black uppercase tracking-widest">5,000+ Pros Online</p>
                </div>
            </div>
        </div>

        <!-- Right Side: Luxury Form -->
        <div class="flex-1 flex items-center justify-center p-8 bg-white relative">
            <!-- Hub-style Backdrop -->
            <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-50 rounded-full blur-3xl opacity-50 -mr-48 -mt-48"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-rose-50 rounded-full blur-3xl opacity-50 -ml-48 -mb-48"></div>

            <div class="w-full max-w-md relative z-10">
                <!-- Logo -->
                <div class="flex flex-col items-center mb-12">
                    <div class="w-20 h-20 rounded-[1.8rem] bg-gradient-to-tr from-indigo-500 to-rose-500 p-0.5 shadow-2xl mb-6">
                        <div class="w-full h-full bg-white rounded-[1.6rem] flex items-center justify-center">
                            <svg class="w-10 h-10 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    </div>
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight">Welcome Back</h2>
                    <p class="text-gray-400 text-sm font-bold uppercase tracking-widest mt-2 italic">Ready for your next capture?</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-6 text-indigo-600 font-bold text-center text-sm" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-8">
                    @csrf

                    <!-- Email -->
                    <div class="space-y-3">
                        <label for="email" class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 placeholder:text-gray-300" placeholder="your@email.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs font-black uppercase tracking-[0.2em] text-gray-400">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[10px] font-black text-indigo-600 uppercase tracking-widest hover:text-indigo-700 transition">Forgot?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required class="w-full px-6 py-5 rounded-2xl border-gray-50 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-semibold text-lg text-gray-900 placeholder:text-gray-300" placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer group">
                            <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-gray-200 text-indigo-600 focus:ring-indigo-500 transition">
                            <span class="ml-3 text-[11px] font-black text-gray-500 uppercase tracking-widest group-hover:text-gray-900 transition">Stay signed in</span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full py-6 rounded-3xl bg-indigo-600 text-white font-black text-xl hover:bg-indigo-700 transform transition hover:-translate-y-1 shadow-[0_20px_50px_rgba(79,70,229,0.3)] active:scale-95 flex items-center justify-center">
                        Login to PhotoJan
                        <svg class="w-6 h-6 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </button>
                    
                    <p class="text-center text-sm font-medium text-gray-500 mt-10">
                        New here? 
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="font-black text-indigo-600 hover:text-indigo-700 transition ml-1 uppercase tracking-widest text-[11px]">Create an Account</a>
                        @endif
                    </p>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
