<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Medication Log - {{ config('app.name', 'Clinical Serenity') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // (Keep your full color definitions)
                        "on-primary-fixed-variant": "#00497e", "surface-bright": "#f9f9ff",
                        // ... all others as provided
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
        body { font-family: 'Inter', sans-serif; }
        .font-manrope { font-family: 'Manrope', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
    </style>
</head>
<body class="bg-surface text-on-surface selection:bg-primary-fixed">

    {{-- Sidebar (Nurse Navigation) --}}
    <aside class="h-screen w-72 fixed left-0 top-0 hidden md:flex flex-col bg-slate-50 dark:bg-slate-950 tonal-layering bg-slate-100/50 dark:bg-slate-900/50 py-8 gap-1 font-inter text-sm font-medium tracking-wide">
        <div class="px-8 mb-8">
            <h1 class="font-manrope font-bold text-blue-800 dark:text-blue-200 text-xl">Clinic Central</h1>
            <p class="text-xs text-slate-500">Health Provider Portal</p>
        </div>
        <nav class="flex-grow space-y-1">
            <a href="{{ route('nurse.dashboard') }}" class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200">
                <span class="material-symbols-outlined mr-3">dashboard</span> Dashboard
            </a>
            <a href="{{ route('nurse.records') }}" class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200">
                <span class="material-symbols-outlined mr-3">personal_injury</span> Patient Records
            </a>
            <a href="{{ route('nurse.appointments') }}" class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200">
                <span class="material-symbols-outlined mr-3">calendar_month</span> Appointments
            </a>
            <a href="{{ route('nurse.referrals') }}" class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200">
                <span class="material-symbols-outlined mr-3">medical_information</span> Consultations
            </a>
            <a href="{{ route('nurse.medication') }}" class="flex items-center bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-xl mx-4 py-3 px-4 shadow-sm font-bold scale-98 active:scale-95 transition-transform duration-200">
                <span class="material-symbols-outlined mr-3" style="font-variation-settings: 'FILL' 1;">medication</span> Pharmacy
            </a>
            <a href="{{ route('nurse.reports') }}" class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200">
                <span class="material-symbols-outlined mr-3">analytics</span> Reports
            </a>
        </nav>
        <div class="mt-auto pt-6 space-y-1">
            <button class="mx-8 mb-6 py-3 px-6 bg-primary text-on-primary rounded-xl font-bold shadow-lg hover:shadow-primary/20 transition-all active:scale-95 bg-gradient-to-br from-primary to-primary-container">
                New Record
            </button>
            <a href="#" class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-2 px-4 hover:text-blue-600 transition-all">
                <span class="material-symbols-outlined mr-3">settings</span> Settings
            </a>
            <a href="#" class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-2 px-4 hover:text-blue-600 transition-all">
                <span class="material-symbols-outlined mr-3">help</span> Support
            </a>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="md:ml-72 min-h-screen flex flex-col">
        {{-- Top Header --}}
        <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl docked full-width top-0 sticky z-30 shadow-sm transition-all duration-300 ease-out">
            <div class="flex justify-between items-center w-full px-8 py-4 max-w-[1920px] mx-auto">
                <div class="flex items-center gap-6">
                    <span class="text-xl font-bold font-manrope text-blue-700 dark:text-blue-300">{{ config('app.name', 'Clinical Serenity') }}</span>
                    <div class="hidden lg:flex items-center bg-slate-100 dark:bg-slate-800 rounded-full px-4 py-1.5 gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-sm">search</span>
                        <input class="bg-transparent border-none focus:ring-0 text-sm w-64 placeholder:text-slate-400"
                               placeholder="Search pharmacy logs..." type="text" />
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-blue-600 dark:text-blue-400 font-manrope font-semibold tracking-tight">Nurse Portal</span>
                    <div class="flex gap-2">
                        <button class="p-2 text-slate-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-all">
                            <span class="material-symbols-outlined">notifications</span>
                        </button>
                        <button class="p-2 text-slate-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-all">
                            <span class="material-symbols-outlined">dark_mode</span>
                        </button>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-surface-container-highest overflow-hidden border-2 border-white shadow-sm">
                        <img alt="User profile" class="w-full h-full object-cover"
                             src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/100' }}" />
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <section class="p-8 max-w-[1600px] w-full mx-auto space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold font-manrope text-on-surface tracking-tight">Medication Log</h2>
                    <p class="text-on-surface-variant mt-1">Daily administration history for student healthcare</p>
                </div>
                <a href="{{ route('nurse.medication.create') }}" class="flex items-center gap-2 px-6 py-3.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-xl font-bold shadow-lg shadow-primary/10 hover:shadow-primary/20 transition-all active:scale-95">
                    <span class="material-symbols-outlined">add</span>
                    Log New Medication
                </a>
            </div>

            {{-- Stats and Stock Alerts --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-surface-container-low rounded-3xl p-6 space-y-4">
                        <h3 class="font-manrope font-bold text-lg text-primary">Daily Overview</h3>
                        <div class="space-y-4">
                            <div class="bg-surface-container-lowest p-4 rounded-2xl shadow-sm">
                                <p class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold text-[10px]">Total Administered</p>
                                <p class="text-3xl font-bold font-manrope text-on-surface mt-1">{{ $stats['total_administered'] ?? 0 }}</p>
                            </div>
                            <div class="bg-surface-container-lowest p-4 rounded-2xl shadow-sm border-l-4 border-tertiary">
                                <p class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold text-[10px]">Pending Scheduled</p>
                                <p class="text-3xl font-bold font-manrope text-on-surface mt-1">{{ $stats['pending_scheduled'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-outline-variant/10 overflow-hidden relative">
                        <div class="relative z-10">
                            <h3 class="font-manrope font-bold text-lg text-on-surface">Pharmacy Stock</h3>
                            <p class="text-xs text-on-surface-variant mb-4">Urgent replenishment needed</p>
                            <ul class="space-y-3">
                                @forelse ($stockAlerts as $stock)
                                    <li class="flex justify-between items-center text-sm">
                                        <span class="text-on-surface-variant">{{ $stock->name }}</span>
                                        <span class="px-2 py-1 rounded-lg text-xs font-bold
                                            @if($stock->quantity <= 5) bg-error-container text-on-error-container
                                            @else bg-surface-container-high text-on-surface @endif">
                                            {{ $stock->quantity }} left
                                        </span>
                                    </li>
                                @empty
                                    <li class="text-sm text-on-surface-variant">All stock levels adequate.</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="absolute bottom-0 right-0 opacity-5">
                            <span class="material-symbols-outlined text-9xl">pill</span>
                        </div>
                    </div>
                </div>

                {{-- Medication Log Table --}}
                <div class="lg:col-span-3">
                    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-surface-container-low/50">
                                        <th class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">Student Name</th>
                                        <th class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">Medication</th>
                                        <th class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">Dose</th>
                                        <th class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">Time</th>
                                        <th class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">Administered By</th>
                                        <th class="px-6 py-5"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse ($medications as $med)
                                        <tr class="hover:bg-surface-container-low transition-colors group">
                                            <td class="px-6 py-5">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs">
                                                        {{ strtoupper(substr($med->student->first_name ?? '?', 0, 1).substr($med->student->last_name ?? '?', 0, 1)) }}
                                                    </div>
                                                    <span class="font-semibold text-on-surface">{{ $med->student->full_name ?? 'Unknown Student' }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5">
                                                <div class="flex items-center gap-2">
                                                    <span class="material-symbols-outlined text-primary text-sm">medication</span>
                                                    <span class="text-on-surface-variant text-sm">{{ $med->medication_name }}</span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-5 text-sm text-on-surface-variant">{{ $med->dosage }}</td>
                                            <td class="px-6 py-5">
                                                <span class="px-3 py-1 bg-surface-container text-primary font-manrope font-bold text-xs rounded-full">
                                                    {{ $med->administered_at->format('h:i A') }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-5">
                                                <span class="text-sm font-medium text-on-surface">{{ $med->administeredBy->name ?? 'N/A' }}</span>
                                            </td>
                                            <td class="px-6 py-5 text-right">
                                                <button class="p-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <span class="material-symbols-outlined text-outline">more_vert</span>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-12 text-center text-on-surface-variant text-sm">
                                                No medication logs for today. Click "Log New Medication" to begin.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom Compliance Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-surface-container rounded-3xl p-6 flex items-center gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl">clinical_notes</span>
                    </div>
                    <div>
                        <h4 class="font-manrope font-bold text-on-surface">Compliance Check</h4>
                        <p class="text-xs text-on-surface-variant mt-1">{{ $stats['compliance_rate'] ?? 0 }}% record accuracy this week</p>
                    </div>
                </div>
                <div class="bg-surface-container rounded-3xl p-6 flex items-center gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-tertiary/10 flex items-center justify-center text-tertiary">
                        <span class="material-symbols-outlined text-3xl">verified_user</span>
                    </div>
                    <div>
                        <h4 class="font-manrope font-bold text-on-surface">Parental Consents</h4>
                        <p class="text-xs text-on-surface-variant mt-1">All active logs have valid consent</p>
                    </div>
                </div>
                <div class="bg-surface-container rounded-3xl p-6 flex items-center gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-error-container/20 flex items-center justify-center text-error">
                        <span class="material-symbols-outlined text-3xl">warning</span>
                    </div>
                    <div>
                        <h4 class="font-manrope font-bold text-on-surface">Critical Alerts</h4>
                        <p class="text-xs text-on-surface-variant mt-1">{{ $allergyCount ?? 0 }} allergies noted in today's roster</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="w-full py-6 mt-auto bg-slate-50 dark:bg-slate-950 tonal-shift-top border-t border-slate-100 dark:border-slate-900 flex flex-col md:flex-row justify-between items-center px-12 gap-4">
            <p class="font-manrope font-bold text-slate-400 dark:text-slate-600 text-[10px] tracking-widest uppercase">© {{ date('Y') }} Clinical Serenity Management. All Rights Reserved.</p>
            <div class="flex gap-8">
                <a href="#" class="font-inter text-[10px] font-bold tracking-widest uppercase text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100">Emergency Protocol</a>
                <a href="#" class="font-inter text-[10px] font-bold tracking-widest uppercase text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100">Privacy Policy</a>
                <a href="#" class="font-inter text-[10px] font-bold tracking-widest uppercase text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100">Compliance</a>
            </div>
        </footer>
    </main>
</body>
</html>
