<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Prescriptions Management | {{ config('app.name', 'Clinical Serenity') }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <!-- Tailwind (CDN for development) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-primary-fixed-variant": "#00497e",
                        "surface-bright": "#f9f9ff",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed-dim": "#74db9d",
                        "surface-variant": "#d9e3f9",
                        "on-primary-fixed": "#001d37",
                        "error-container": "#ffdad6",
                        "background": "#f9f9ff",
                        "primary-fixed": "#d2e4ff",
                        "on-background": "#121c2c",
                        "surface-tint": "#0061a5",
                        "surface": "#f9f9ff",
                        "on-primary": "#ffffff",
                        "secondary-fixed-dim": "#bcc8cf",
                        "tertiary-fixed": "#91f8b8",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#0e8551",
                        "on-secondary-container": "#58646a",
                        "primary-container": "#2178c3",
                        "on-secondary-fixed-variant": "#3c494e",
                        "on-error": "#ffffff",
                        "inverse-surface": "#273141",
                        "surface-container-low": "#f0f3ff",
                        "surface-dim": "#d0daf0",
                        "on-secondary-fixed": "#111d22",
                        "surface-container-high": "#dee8ff",
                        "inverse-on-surface": "#ebf1ff",
                        "error": "#ba1a1a",
                        "primary-fixed-dim": "#9fcaff",
                        "on-tertiary-container": "#f6fff5",
                        "secondary-container": "#d5e2e9",
                        "on-surface-variant": "#414751",
                        "on-surface": "#121c2c",
                        "tertiary": "#006a3e",
                        "outline": "#717782",
                        "secondary": "#546066",
                        "primary": "#005ea1",
                        "inverse-primary": "#9fcaff",
                        "on-error-container": "#93000a",
                        "on-primary-container": "#fdfcff",
                        "on-tertiary-fixed": "#002110",
                        "surface-container-highest": "#d9e3f9",
                        "on-tertiary-fixed-variant": "#00522f",
                        "secondary-fixed": "#d8e4eb",
                        "outline-variant": "#c0c7d3",
                        "surface-container": "#e7eeff",
                        "on-secondary": "#ffffff"
                    },
                    borderRadius: {
                        DEFAULT: "0.125rem",
                        lg: "0.25rem",
                        xl: "0.5rem",
                        full: "0.75rem"
                    },
                    fontFamily: {
                        headline: ["Manrope"],
                        body: ["Inter"],
                        label: ["Inter"]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .primary-gradient {
            background: linear-gradient(135deg, #005ea1 0%, #2178c3 100%);
        }
        .ghost-border {
            box-shadow: 0 0 0 1px rgba(192, 199, 211, 0.15);
        }
    </style>
</head>
<body class="bg-surface font-body text-on-surface">
    <!-- Sidebar (Doctor navigation) -->
    <nav class="bg-slate-50 dark:bg-slate-950 h-screen w-72 fixed left-0 top-0 hidden md:flex flex-col">
        <div class="flex flex-col h-full py-8 gap-1">
            <div class="px-8 mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-on-primary-container">medical_services</span>
                    </div>
                    <div>
                        <h1 class="font-manrope font-bold text-blue-800 dark:text-blue-200 text-lg leading-tight">Clinic Central</h1>
                        <p class="font-inter text-xs font-medium tracking-wide text-slate-500 uppercase">Health Provider Portal</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Links (replace # with real routes where you have them) -->
            <a href="{{ route('doctor.dashboard') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3 text-sm font-medium">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="{{ route('doctor.history') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3 text-sm font-medium">
                <span class="material-symbols-outlined">personal_injury</span> Patient Records
            </a>
            <a href="{{ route('doctor.schedule') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3 text-sm font-medium">
                <span class="material-symbols-outlined">calendar_month</span> Appointments
            </a>
            <a href="{{ route('doctor.consultations') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3 text-sm font-medium">
                <span class="material-symbols-outlined">medical_information</span> Consultations
            </a>
            <!-- Active Link -->
            <a href="{{ route('doctor.prescriptions') }}" class="bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-xl mx-4 py-3 px-4 shadow-sm flex items-center gap-3 text-sm font-bold">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">medication</span> Pharmacy
            </a>
            <a href="#" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3 text-sm font-medium">
                <span class="material-symbols-outlined">analytics</span> Reports
            </a>

            <div class="mt-8 px-8">
                <button class="w-full primary-gradient text-white py-3 rounded-xl font-manrope font-bold shadow-md hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">add</span> New Record
                </button>
            </div>
            <div class="mt-auto pt-8 border-t border-slate-200/50 flex flex-col gap-1">
                <a href="#" class="text-slate-500 mx-4 py-3 px-4 hover:text-blue-600 text-sm font-medium flex items-center gap-3">
                    <span class="material-symbols-outlined">settings</span> Settings
                </a>
                <a href="#" class="text-slate-500 mx-4 py-3 px-4 hover:text-blue-600 text-sm font-medium flex items-center gap-3">
                    <span class="material-symbols-outlined">help</span> Support
                </a>
            </div>
        </div>
    </nav>

    <!-- Top bar -->
    <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl sticky top-0 z-40 shadow-sm md:ml-72">
        <div class="flex justify-between items-center w-full px-8 py-4 max-w-[1920px] mx-auto">
            <div class="flex items-center gap-8">
                <span class="text-xl font-bold font-manrope text-blue-700 dark:text-blue-300">{{ config('app.name', 'Clinical Serenity') }}</span>
                <div class="hidden lg:flex relative items-center">
                    <span class="material-symbols-outlined absolute left-3 text-slate-400">search</span>
                    <form action="{{ route('doctor.prescriptions') }}" method="GET">
                        <input name="search" value="{{ request('search') }}"
                               class="pl-10 pr-4 py-2 bg-white dark:bg-slate-800 rounded-full border-none focus:ring-2 focus:ring-primary/20 w-64 text-sm"
                               placeholder="Search patient or medication..." type="text" />
                    </form>
                </div>
            </div>
            <div class="flex items-center gap-6">
                <span class="text-slate-500 font-manrope font-semibold">Doctor Portal</span>
                <div class="flex items-center gap-4">
                    <span class="material-symbols-outlined text-slate-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 p-2 rounded-lg transition-all cursor-pointer">notifications</span>
                    <span class="material-symbols-outlined text-slate-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 p-2 rounded-lg transition-all cursor-pointer">dark_mode</span>
                    <img alt="User profile" class="w-10 h-10 rounded-full object-cover ring-2 ring-primary-container"
                         src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/100' }}" />
                </div>
            </div>
        </div>
    </header>

    <!-- Main content -->
    <main class="md:ml-72 min-h-screen p-8">
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div class="max-w-2xl">
                <nav class="flex gap-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">
                    <span>Clinic Central</span> <span>/</span> <span class="text-primary">Pharmacy</span>
                </nav>
                <h2 class="font-manrope text-4xl font-bold text-on-surface mb-4">Prescription History</h2>
                <p class="text-slate-500 leading-relaxed max-w-lg">
                    Manage and track all medical dispensations. Maintain precise records of dosages, durations, and administrative logs.
                </p>
            </div>
            <a href="{{ route('doctor.prescriptions.create') }}" class="primary-gradient text-on-primary-container px-8 py-4 rounded-xl font-manrope font-bold flex items-center gap-3 shadow-xl hover:scale-105 active:scale-95 transition-all">
                <span class="material-symbols-outlined">edit_note</span> Write New Prescription
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="md:col-span-2 bg-surface-container-lowest rounded-xl p-6 ghost-border relative overflow-hidden flex flex-col justify-between">
                <div class="absolute top-0 right-0 p-4">
                    <span class="inline-flex items-center rounded-full bg-error-container px-2 py-1 text-xs font-bold text-on-error-container">
                        <span class="h-1.5 w-1.5 rounded-full bg-error mr-1.5"></span>
                        {{ $stats['refills_needed'] ?? 0 }} REFILLS NEEDED
                    </span>
                </div>
                <div>
                    <h3 class="font-manrope font-bold text-slate-400 text-xs uppercase tracking-widest mb-2">Active Monitor</h3>
                    <p class="font-manrope text-2xl font-bold text-on-surface">Medication Adherence</p>
                </div>
                <div class="mt-6 flex items-end gap-2">
                    <span class="font-manrope text-5xl font-bold text-primary">{{ $stats['adherence'] ?? 94.2 }}%</span>
                    <span class="text-tertiary font-bold text-sm mb-2 flex items-center">
                        <span class="material-symbols-outlined text-sm">trending_up</span> +2.1%
                    </span>
                </div>
            </div>
            <div class="bg-surface-container-low rounded-xl p-6 flex flex-col justify-between">
                <h3 class="font-manrope font-bold text-slate-400 text-xs uppercase tracking-widest">Total Issued</h3>
                <div class="flex items-center justify-between">
                    <span class="font-manrope text-4xl font-bold text-on-surface">{{ $stats['total_issued'] ?? 0 }}</span>
                    <span class="material-symbols-outlined text-primary-container text-3xl">history</span>
                </div>
            </div>
            <div class="bg-surface-container-low rounded-xl p-6 flex flex-col justify-between">
                <h3 class="font-manrope font-bold text-slate-400 text-xs uppercase tracking-widest">Students Treated</h3>
                <div class="flex items-center justify-between">
                    <span class="font-manrope text-4xl font-bold text-on-surface">{{ $stats['students_treated'] ?? 0 }}</span>
                    <span class="material-symbols-outlined text-primary-container text-3xl">groups</span>
                </div>
            </div>
        </div>

        <!-- Prescriptions Table -->
        <div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-sm">
            <div class="p-6 border-b border-surface-container flex justify-between items-center">
                <h3 class="font-manrope font-bold text-lg text-on-surface">Recent Prescriptions</h3>
                <div class="flex gap-2">
                    <button class="p-2 hover:bg-surface-container rounded-lg transition-colors text-slate-400"><span class="material-symbols-outlined">filter_list</span></button>
                    <button class="p-2 hover:bg-surface-container rounded-lg transition-colors text-slate-400"><span class="material-symbols-outlined">download</span></button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low/50">
                            <th class="px-8 py-4 font-manrope font-bold text-xs uppercase tracking-wider text-slate-500">Student</th>
                            <th class="px-8 py-4 font-manrope font-bold text-xs uppercase tracking-wider text-slate-500">Medication</th>
                            <th class="px-8 py-4 font-manrope font-bold text-xs uppercase tracking-wider text-slate-500">Dosage</th>
                            <th class="px-8 py-4 font-manrope font-bold text-xs uppercase tracking-wider text-slate-500">Duration</th>
                            <th class="px-8 py-4 font-manrope font-bold text-xs uppercase tracking-wider text-slate-500">Status</th>
                            <th class="px-8 py-4 font-manrope font-bold text-xs uppercase tracking-wider text-slate-500 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($prescriptions as $prescription)
                            @php
                                $statusColors = [
                                    'active'     => 'bg-tertiary-fixed text-on-tertiary-fixed-variant',
                                    'chronic'    => 'bg-surface-container-highest text-on-surface-variant',
                                    'refill_due' => 'bg-error-container text-on-error-container',
                                ];
                                $statusClass = $statusColors[$prescription->status] ?? 'bg-surface-container-highest text-on-surface-variant';
                            @endphp
                            <tr class="group hover:bg-surface-container-low transition-colors">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <img alt="{{ $prescription->student->name }}"
                                             class="w-10 h-10 rounded-full object-cover"
                                             src="{{ $prescription->student->avatar_url ?? 'https://placehold.co/40' }}" />
                                        <div>
                                            <p class="font-bold text-on-surface text-sm">{{ $prescription->student->name }}</p>
                                            <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $prescription->student->grade_section ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-primary text-lg">pill</span>
                                        <span class="font-medium text-sm">{{ $prescription->medication_name }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="font-bold text-sm text-on-surface">{{ $prescription->dosage }}
                                        <span class="text-slate-400 font-medium">/ {{ $prescription->frequency }}</span>
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-sm text-slate-600">{{ $prescription->duration }}</td>
                                <td class="px-8 py-5">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $statusClass }}">
                                        {{ strtoupper(str_replace('_', ' ', $prescription->status)) }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <a href="{{ route('doctor.prescriptions.show', $prescription) }}" class="p-2 text-slate-400 hover:text-primary transition-colors">
                                        <span class="material-symbols-outlined">visibility</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-8 py-10 text-center text-slate-400 text-sm">
                                    No prescriptions found. Write the first one!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="p-6 bg-slate-50/30 flex justify-between items-center">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                    Showing {{ $prescriptions->firstItem() ?? 0 }} to {{ $prescriptions->lastItem() ?? 0 }} of {{ $prescriptions->total() }} entries
                </p>
                <div class="flex gap-2">
                    {{ $prescriptions->links() }}
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-50 dark:bg-slate-950 w-full py-6 mt-auto border-t border-slate-100 md:ml-72 md:w-[calc(100%-18rem)]">
        <div class="flex flex-col md:flex-row justify-between items-center px-12 gap-4">
            <span class="font-manrope font-bold text-slate-400">© {{ date('Y') }} Clinical Serenity Management. All Rights Reserved.</span>
            <div class="flex gap-8">
                <a href="#" class="text-[10px] font-bold uppercase text-slate-400 hover:text-blue-500">Emergency Protocol</a>
                <a href="#" class="text-[10px] font-bold uppercase text-slate-400 hover:text-blue-500">Privacy Policy</a>
                <a href="#" class="text-[10px] font-bold uppercase text-slate-400 hover:text-blue-500">Compliance</a>
            </div>
        </div>
    </footer>
</body>
</html>