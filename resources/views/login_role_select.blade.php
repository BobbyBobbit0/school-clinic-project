<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name', 'Clinical Serenity') }} | Secure Access</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // (keep your full color config as in previous examples)
                        "on-error": "#ffffff", "inverse-primary": "#9fcaff", "background": "#f9f9ff",
                        // ... all others
                    },
                    borderRadius: {
                        DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem",
                    },
                    fontFamily: {
                        headline: ["Manrope"], body: ["Inter"], label: ["Inter"],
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
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .auth-gradient {
            background: linear-gradient(135deg, #005ea1 0%, #2178c3 100%);
        }

        .text-editorial-gradient {
            background: linear-gradient(to bottom right, #001d37, #005ea1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Role radio buttons: hide actual input, style the label */
        .role-radio input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .role-radio label {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .role-radio input[type="radio"]:checked+label {
            border-color: #005ea1;
            background-color: rgba(0, 94, 161, 0.05);
        }

        .role-radio input[type="radio"]:checked+label .material-symbols-outlined {
            font-variation-settings: 'FILL' 1;
        }
    </style>
</head>

<body
    class="bg-surface font-body text-on-surface min-h-screen flex flex-col selection:bg-primary-fixed selection:text-on-primary-fixed">
    {{-- Animated background blobs --}}
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-primary-container/20 rounded-full blur-[120px]">
        </div>
        <div class="absolute top-[60%] -right-[5%] w-[35%] h-[35%] bg-tertiary-fixed/30 rounded-full blur-[100px]">
        </div>
    </div>

    <header
        class="sticky top-0 z-50 bg-white/80 dark:bg-slate-900/80 backdrop-blur-lg border-b border-slate-100/50 dark:border-slate-800/50 shadow-sm flex justify-between items-center w-full px-6 py-4 max-w-[1920px] mx-auto">
        <a href="{{ route('landing') }}" class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-3xl"
                style="font-variation-settings: 'FILL' 1;">medical_services</span>
            <span
                class="text-xl font-bold font-headline text-primary">{{ config('app.name', 'Clinical Serenity') }}</span>
        </a>
        <div class="flex items-center gap-4">
            <button
                class="material-symbols-outlined p-2 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-lg transition-all duration-200">dark_mode</button>
            <button
                class="material-symbols-outlined p-2 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-lg transition-all duration-200">help</button>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center p-6 relative z-10">
        <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            {{-- Left Column: Brand & Stats --}}
            <div class="hidden lg:flex flex-col gap-8">
                <div>
                    <span class="font-label text-xs tracking-[0.2em] uppercase text-primary font-bold mb-4 block">Secure
                        Access Portal</span>
                    <h1 class="font-headline text-5xl font-bold leading-tight text-editorial-gradient">Your sanctuary
                        for school health management.</h1>
                    <p class="mt-6 text-on-surface-variant text-lg leading-relaxed max-w-md">
                        Precision care meets intuitive design. Access student health records, manage consultations, and
                        track clinical inventory with professional authority.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
                        <span
                            class="font-headline text-3xl font-bold text-primary">{{ number_format($stats['active_students'] ?? 0) }}</span>
                        <p class="text-xs font-label text-on-surface-variant uppercase mt-1">Active Students</p>
                    </div>
                    <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/10">
                        <span
                            class="font-headline text-3xl font-bold text-tertiary">{{ $stats['clearance_rate'] ?? 98 }}%</span>
                        <p class="text-xs font-label text-on-surface-variant uppercase mt-1">Clearance Rate</p>
                    </div>
                </div>
            </div>

            {{-- Right Column: Login Form --}}
            <div
                class="bg-surface-container-lowest shadow-2xl shadow-on-surface/5 rounded-3xl p-8 lg:p-10 border border-outline-variant/20 relative">
                <div class="mb-10 text-center lg:text-left">
                    <h2 class="font-headline text-2xl font-semibold text-on-surface">Welcome Back</h2>
                    <p class="text-on-surface-variant text-sm mt-1">Please select your role and enter credentials.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-8">
                    @csrf

                    {{-- 1. Role Selection --}}
                    <fieldset>
                        <legend
                            class="font-label text-[11px] font-bold uppercase tracking-wider text-outline mb-4 block">1.
                            Identity Selection</legend>
                        <div class="grid grid-cols-3 gap-3 role-radio">
                            @php $roles = ['nurse', 'doctor', 'student']; @endphp
                            @foreach ($roles as $role)
                                <div class="relative">
                                    <input type="radio" name="role" id="role-{{ $role }}" value="{{ $role }}"
                                        class="absolute opacity-0" {{ old('role') == $role ? 'checked' : '' }} required>
                                    <label for="role-{{ $role }}"
                                        class="flex flex-col items-center justify-center p-4 rounded-xl bg-surface-container-low hover:bg-primary-container/10 border-2 border-transparent cursor-pointer transition-all duration-200">
                                        <span
                                            class="material-symbols-outlined text-primary mb-2 text-2xl transition-transform">
                                            @if($role === 'nurse') medical_information
                                            @elseif($role === 'doctor') stethoscope
                                            @else person
                                            @endif
                                        </span>
                                        <span
                                            class="font-label text-xs font-bold text-on-surface">{{ ucfirst($role) }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('role')
                            <p class="text-error text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    {{-- 2. Credentials --}}
                    <div class="space-y-5">
                        <div class="space-y-1.5">
                            <label
                                class="font-label text-[11px] font-bold uppercase tracking-wider text-outline block">2.
                                Security Credentials</label>

                            {{-- Email --}}
                            <div class="relative group">
                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline text-lg group-focus-within:text-primary transition-colors">alternate_email</span>
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="w-full pl-12 pr-4 py-4 bg-surface-container-lowest border-none rounded-xl ring-1 ring-outline-variant/40 focus:ring-2 focus:ring-primary focus:shadow-lg focus:shadow-primary/10 transition-all outline-none text-sm placeholder:text-outline/60"
                                    placeholder="Professional Email" />
                            </div>
                            @error('email')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            {{-- Password --}}
                            <div class="relative group">
                                <span
                                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline text-lg group-focus-within:text-primary transition-colors">lock_person</span>
                                <input type="password" name="password" required
                                    class="w-full pl-12 pr-12 py-4 bg-surface-container-lowest border-none rounded-xl ring-1 ring-outline-variant/40 focus:ring-2 focus:ring-primary focus:shadow-lg focus:shadow-primary/10 transition-all outline-none text-sm placeholder:text-outline/60"
                                    placeholder="Secure Password" />
                                <button type="button"
                                    class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 text-outline text-lg hover:text-on-surface transition-colors"
                                    onclick="const pwd = this.previousElementSibling; pwd.type = pwd.type === 'password' ? 'text' : 'password';">
                                    visibility_off
                                </button>
                            </div>
                            @error('password')
                                <p class="text-error text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Remember me & reset --}}
                        <div class="flex items-center justify-between text-xs px-1">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" name="remember"
                                    class="w-4 h-4 rounded-lg border-outline-variant text-primary focus:ring-primary cursor-pointer transition-all"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <span
                                    class="text-on-surface-variant font-medium group-hover:text-on-surface transition-colors">Stay
                                    Signed In</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-primary font-bold hover:underline">Reset Credentials?</a>
                            @endif
                        </div>

                        <button type="submit"
                            class="w-full auth-gradient text-on-primary py-4 rounded-xl font-headline font-bold text-base shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 transition-all duration-300 scale-100 active:scale-[0.98] mt-4 flex items-center justify-center gap-2">
                            <span>Authenticate Identity</span>
                            <span class="material-symbols-outlined text-lg">arrow_forward</span>
                        </button>
                    </div>
                </form>

                <div class="mt-10 pt-8 border-t border-outline-variant/10 text-center">
                    <p class="text-xs text-on-surface-variant">
                        By signing in, you agree to our
                        <a href="#" class="text-primary hover:underline font-semibold">Clinic Terms</a> &amp;
                        <a href="#" class="text-primary hover:underline font-semibold">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <footer
        class="bg-slate-100 dark:bg-slate-950 w-full py-8 mt-auto flex flex-col md:flex-row justify-between items-center px-12 gap-4">
        <div class="flex items-center gap-6">
            <span
                class="font-headline font-bold text-slate-800 dark:text-slate-200">{{ config('app.name', 'Clinical Serenity') }}</span>
            <span class="text-[10px] font-label tracking-widest uppercase text-slate-400">Security: AES-256
                Encrypted</span>
        </div>
        <p class="font-body text-xs tracking-wide uppercase text-slate-500 dark:text-slate-500">© {{ date('Y') }}
            Clinical Serenity Management. All Rights Reserved.</p>
        <div class="flex gap-6">
            <a href="#"
                class="font-body text-xs tracking-wide uppercase text-slate-500 hover:text-blue-500 transition-colors">Emergency
                Hotline</a>
            <a href="#"
                class="font-body text-xs tracking-wide uppercase text-slate-500 hover:text-blue-500 transition-colors">Privacy
                Policy</a>
            <a href="#"
                class="font-body text-xs tracking-wide uppercase text-slate-500 hover:text-blue-500 transition-colors">Clinic
                Terms</a>
        </div>
    </footer>

    {{-- System Status Bar (bottom) --}}
    <div
        class="fixed bottom-8 left-1/2 -translate-x-1/2 bg-surface-container-lowest/80 backdrop-blur-md px-6 py-3 rounded-full shadow-xl border border-outline-variant/10 hidden md:flex items-center gap-6">
        <div class="flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-tertiary"></div>
            <span class="text-[10px] font-label font-bold uppercase text-on-surface-variant">System Status:
                Optimal</span>
        </div>
        <div class="w-[1px] h-4 bg-outline-variant/40"></div>
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-sm text-on-surface-variant">location_on</span>
            <span class="text-[10px] font-label font-bold uppercase text-on-surface-variant">Server: US-East-1</span>
        </div>
    </div>
</body>

</html>