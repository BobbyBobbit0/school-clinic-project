{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name', 'Clinical Serenity') }} | School Clinic Management System</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // ... (keep your full theme as provided)
                    },
                    borderRadius: {
                        // ... (keep your full theme)
                    },
                    fontFamily: {
                        headline: ["Manrope"],
                        body: ["Inter"],
                        label: ["Inter"],
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .signature-gradient {
            background: linear-gradient(135deg, #005ea1 0%, #2178c3 100%);
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed">

    {{-- Top Navigation --}}
    <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-lg border-b border-slate-100/50 dark:border-slate-800/50 shadow-sm fixed top-0 w-full z-50">
        <div class="flex justify-between items-center w-full px-6 py-3 max-w-[1920px] mx-auto">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <div class="w-10 h-10 signature-gradient rounded-xl flex items-center justify-center text-white">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1">health_and_safety</span>
                </div>
                <span class="text-xl font-bold font-headline text-blue-700 dark:text-blue-300">{{ config('app.name', 'Clinical Serenity') }}</span>
            </a>
            <nav class="hidden md:flex items-center gap-8 font-headline font-semibold tracking-tight">
                <a href="/" class="text-blue-700 dark:text-blue-400 font-bold border-b-2 border-blue-600 py-1 transition-all duration-200">Home</a>
                <a href="#features" class="text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-colors py-1">Features</a>
                <a href="#about" class="text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-colors py-1">About</a>
                <a href="#contact" class="text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-colors py-1">Contact</a>
            </nav>
            <div class="flex items-center gap-4">
                <button class="p-2 text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-lg transition-all">
                    <span class="material-symbols-outlined">dark_mode</span>
                </button>
                <button class="p-2 text-slate-500 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-lg transition-all">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <a href="{{ route('login') }}" class="signature-gradient text-white px-6 py-2 rounded-xl font-headline font-bold text-sm hover:scale-[1.02] active:scale-95 transition-all shadow-md shadow-primary/10 ml-2">
                    Login
                </a>
            </div>
        </div>
    </header>

    <main class="pt-20">
        {{-- Hero Section --}}
        <section class="relative overflow-hidden min-h-[921px] flex items-center px-6 lg:px-24">
            <div class="absolute inset-0 z-0">
                <div class="absolute top-[-10%] right-[-10%] w-[60%] h-[60%] bg-primary/5 rounded-full blur-[120px]"></div>
                <div class="absolute bottom-[-5%] left-[-5%] w-[40%] h-[40%] bg-tertiary/5 rounded-full blur-[100px]"></div>
            </div>
            <div class="container mx-auto grid lg:grid-cols-2 gap-12 items-center relative z-10">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container rounded-full text-primary font-label text-xs uppercase tracking-widest font-bold">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                        </span>
                        Next Generation Healthcare
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-headline font-bold text-on-surface leading-[1.1] tracking-tight">
                        School Clinic <br />
                        <span class="text-primary">Management System</span>
                    </h1>
                    <p class="text-xl text-on-surface-variant max-w-lg leading-relaxed font-body">
                        Streamlining student health records, consultations, and medication tracking with editorial precision and clinical authority.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <a href="{{ route('login') }}" class="signature-gradient text-white px-8 py-4 rounded-xl font-headline font-bold flex items-center justify-center gap-3 shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
                            Login as Nurse
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                        <a href="{{ route('login') }}" class="bg-surface-container-high text-primary px-8 py-4 rounded-xl font-headline font-bold flex items-center justify-center gap-3 hover:bg-surface-container-highest transition-all">
                            Login as Doctor
                        </a>
                        <a href="{{ route('login') }}" class="bg-transparent text-primary px-8 py-4 rounded-xl font-headline font-bold border-2 border-primary/10 hover:border-primary/30 transition-all">
                            Patient Portal
                        </a>
                    </div>
                </div>
                {{-- Image and floating cards remain unchanged --}}
                <div class="relative hidden lg:block">
                    <div class="relative z-10 rounded-[2rem] overflow-hidden shadow-2xl rotate-2">
                        <img class="w-full h-auto aspect-[4/5] object-cover" alt="Modern clinic interior"
                             src="https://lh3.googleusercontent.com/aida-public/AB6AXuA7NE36v1hj-zku6fI5tKcOWGMckPf2To5toBIa9oKHZnOqLIMlYz58TLhkkxqX6W-j1i_rCU9reIJ_bFy203Z890yrWBYO_YmOVxnP_Tx3CCi7e1RwhCzSGx7UBcsdU_CuRN61Ps9IWgbLQlf1hPPsWHrzwlVnZBpvuSK9qv6Z1xHHx78fXaxkl3N-Sx13yZA2Rvx8Dzru4kI2A0S-UulDYilnPuFnxsZQJg1iv1RDwpz1jN8MFZhj40tgWw8wiou7XXG7K4kXt7s" />
                    </div>
                    {{-- Floating Stats Card --}}
                    <div class="absolute top-1/4 -left-12 z-20 glass-panel p-6 rounded-2xl shadow-xl border border-white/50 w-64">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
                                <span class="material-symbols-outlined">trending_up</span>
                            </div>
                            <div>
                                <p class="text-xs text-on-surface-variant font-label uppercase">Live Efficiency</p>
                                <p class="text-xl font-headline font-bold text-on-surface">{{ $stats['efficiency'] }}%</p>
                            </div>
                        </div>
                        <div class="h-1.5 w-full bg-surface-container rounded-full overflow-hidden">
                            <div class="h-full bg-tertiary" style="width: {{ $stats['efficiency'] }}%"></div>
                        </div>
                    </div>
                    {{-- Floating Alert Card --}}
                    @if($latestAlert)
                        <div class="absolute bottom-12 -right-8 z-20 bg-surface-container-lowest p-5 rounded-2xl shadow-xl border-l-4 border-primary w-72">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1">notifications_active</span>
                                <div>
                                    <h4 class="font-headline font-bold text-on-surface text-sm">Real-time Alert</h4>
                                    <p class="text-xs text-on-surface-variant mt-1 leading-relaxed">
                                        {{ \Illuminate\Support\Str::limit($latestAlert->symptoms, 70) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Features Section (unchanged, but keep your existing HTML) --}}
        {{-- ... --}}

        {{-- Stats Section (unchanged) --}}
        {{-- ... --}}

        {{-- CTA Section --}}
        <section class="py-24 px-6 lg:px-24">
            <div class="max-w-5xl mx-auto signature-gradient rounded-[3rem] p-12 lg:p-20 text-center relative overflow-hidden shadow-2xl">
                <div class="absolute inset-0 opacity-10 pointer-events-none">
                    <div class="absolute top-0 right-0 w-64 h-64 border-8 border-white rounded-full -translate-y-1/2 translate-x-1/2"></div>
                    <div class="absolute bottom-0 left-0 w-96 h-96 border-4 border-white rounded-full translate-y-1/2 -translate-x-1/2"></div>
                </div>
                <h2 class="text-4xl lg:text-5xl font-headline font-bold text-white mb-8">Ready to Transform Your School Clinic?</h2>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="{{ route('login') }}" class="bg-white text-primary px-10 py-5 rounded-2xl font-headline font-bold hover:bg-surface-container-low hover:scale-105 transition-all shadow-xl">
                        Schedule a Demo
                    </a>
                    <a href="{{ route('login') }}" class="bg-white/10 text-white backdrop-blur-md border border-white/20 px-10 py-5 rounded-2xl font-headline font-bold hover:bg-white/20 transition-all">
                        View Pricing
                    </a>
                </div>
                <p class="mt-8 text-white/70 font-label text-sm uppercase tracking-widest">
                    Available for K-12 and Higher Education Institutions
                </p>
            </div>
        </section>
    </main>

    {{-- Footer (keep your existing footer) --}}
</body>
</html>