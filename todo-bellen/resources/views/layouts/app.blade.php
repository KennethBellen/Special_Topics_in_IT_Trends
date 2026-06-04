<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950 text-slate-100 selection:bg-indigo-500 selection:text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aether Todo - Premium To-Do Manager')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Instrument Sans', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        .glassmorphism {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .glow-orb-1 {
            background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(0,0,0,0) 70%);
        }
        .glow-orb-2 {
            background: radial-gradient(circle, rgba(236, 72, 153, 0.2) 0%, rgba(0,0,0,0) 70%);
        }
        .glow-orb-3 {
            background: radial-gradient(circle, rgba(20, 184, 166, 0.15) 0%, rgba(0,0,0,0) 70%);
        }
    </style>
</head>
<body class="relative min-h-screen overflow-x-hidden flex flex-col">
    <!-- Ambient Glowing Orbs -->
    <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full glow-orb-1 -z-10 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] rounded-full glow-orb-2 -z-10 blur-3xl pointer-events-none"></div>
    <div class="absolute top-[30%] right-[20%] w-[35vw] h-[35vw] rounded-full glow-orb-3 -z-10 blur-3xl pointer-events-none"></div>

    <header class="w-full max-w-6xl mx-auto px-6 py-6 flex items-center justify-between border-b border-white/5">
        <a href="{{ route('todos.index') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-500 via-purple-500 to-teal-400 flex items-center justify-center shadow-lg shadow-indigo-500/20 transform group-hover:scale-105 transition-all duration-300">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </div>
            <div>
                <span class="text-xl font-extrabold tracking-tight bg-gradient-to-r from-white via-indigo-200 to-teal-200 bg-clip-text text-transparent">MY TO-DOs</span>
                <span class="text-xs block text-slate-400 tracking-wider uppercase font-semibold">  Workspace</span>
            </div>
        </a>
    </header>

    <main class="flex-grow w-full max-w-6xl mx-auto px-6 py-10">
        <!-- Toast Notification -->
        @if(session('success'))
            <div id="toast" class="mb-6 flex items-center justify-between p-4 rounded-xl border border-teal-500/20 bg-teal-950/40 backdrop-blur text-teal-200 text-sm shadow-lg shadow-teal-950/20 transform translate-y-0 opacity-100 transition-all duration-500">
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 rounded-lg bg-teal-500/20 flex items-center justify-center text-teal-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="document.getElementById('toast').remove()" class="text-teal-400 hover:text-teal-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast');
                    if(toast) {
                        toast.classList.add('opacity-0', 'translate-y-2');
                        setTimeout(() => toast.remove(), 500);
                    }
                }, 4000);
            </script>
        @endif

        @yield('content')
    </main>

    <footer class="w-full max-w-6xl mx-auto px-6 py-8 border-t border-white/5 text-center text-xs text-slate-500">
        <p>&copy; {{ date('Y') }} All rights reserved.</p>
    </footer>
</body>
</html>
