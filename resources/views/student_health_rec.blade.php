<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Health Records | {{ config('app.name', 'Clinical Serenity') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-primary-fixed-variant": "#00497e", "surface-bright": "#f9f9ff",
                        "surface-container-lowest": "#ffffff", "tertiary-fixed-dim": "#74db9d",
                        // ... include all your color definitions
                    },
                    borderRadius: { DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem" },
                    fontFamily: { headline: ["Manrope"], body: ["Inter"], label: ["Inter"] }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block; vertical-align: middle;
        }
        body { background-color: #f9f9ff; font-family: 'Inter', sans-serif; color: #121c2c; }
        .editorial-shadow { box-shadow: 0 40px 40px -20px rgba(18, 28, 44, 0.04); }
    </style>
</head>
<body class="bg-surface selection:bg-primary-fixed">

    <!-- Sidebar (Nurse) -->
    <aside class="h-screen w-72 fixed left-0 top-0 hidden md:flex flex-col bg-slate-50 dark:bg-slate-950 font-inter text-sm font-medium tracking-wide z-50">
        <div class="px-8 py-10">
            <h1 class="font-manrope font-bold text-blue-800 dark:text-blue-200 text-2xl tracking-tight">Clinic Central</h1>
            <p class="text-slate-400 text-xs mt-1">Health Provider Portal</p>
        </div>
        <div class="flex flex-col gap-1 flex-grow">
            <a href="{{ route('nurse.dashboard') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="{{ route('nurse.records') }}" class="bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-xl mx-4 py-3 px-4 shadow-sm flex items-center gap-3 transition-transform duration-200 active:scale-95">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">personal_injury</span> Patient Records
            </a>
            <a href="{{ route('nurse.appointments') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">calendar_month</span> Appointments
            </a>
            <a href="{{ route('nurse.referrals') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">medical_information</span> Consultations
            </a>
            <a href="{{ route('nurse.medication') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">medication</span> Pharmacy
            </a>
            <a href="{{ route('nurse.reports') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">analytics</span> Reports
            </a>
            <div class="mt-8 px-8">
                <button class="w-full bg-gradient-to-br from-primary to-primary-container text-on-primary py-3 px-4 rounded-xl font-semibold shadow-md hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-sm">add</span> New Record
                </button>
            </div>
        </div>
        <div class="mt-auto py-8 flex flex-col gap-1">
            <a href="#" class="text-slate-400 mx-4 py-3 px-4 hover:text-blue-500 flex items-center gap-3">
                <span class="material-symbols-outlined">settings</span> Settings
            </a>
            <a href="#" class="text-slate-400 mx-4 py-3 px-4 hover:text-blue-500 flex items-center gap-3">
                <span class="material-symbols-outlined">help</span> Support
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="md:ml-72 min-h-screen flex flex-col">
        <!-- Top Header -->
        <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl sticky top-0 shadow-sm z-40">
            <div class="flex justify-between items-center w-full px-8 py-4 max-w-[1920px] mx-auto">
                <div class="flex items-center gap-8">
                    <span class="text-xl font-bold font-manrope text-blue-700 dark:text-blue-300">{{ config('app.name', 'Clinical Serenity') }}</span>
                    <form action="{{ route('nurse.records') }}" method="GET" class="hidden md:flex items-center bg-slate-50/50 rounded-full px-4 py-2 w-96 gap-3">
                        <button type="submit" class="material-symbols-outlined text-slate-400">search</button>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, grade, allergy..." class="bg-transparent border-none focus:ring-0 text-sm w-full" />
                    </form>
                </div>
                <nav class="flex items-center gap-6">
                    <div class="flex items-center gap-2">
                        <button class="hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg p-2 transition-all">
                            <span class="material-symbols-outlined text-slate-500">notifications</span>
                        </button>
                        <button class="hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg p-2 transition-all">
                            <span class="material-symbols-outlined text-slate-500">dark_mode</span>
                        </button>
                    </div>
                    <div class="h-8 w-px bg-slate-100 mx-2"></div>
                    <div class="flex items-center gap-3">
                        <span class="font-manrope font-semibold text-blue-600 dark:text-blue-400">Nurse Portal</span>
                        <img alt="User profile" class="w-10 h-10 rounded-full object-cover ring-2 ring-blue-100"
                             src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/100' }}" />
                    </div>
                </nav>
            </div>
        </header>

        <!-- Page Body -->
        <div class="p-8 md:p-12 flex-grow">
            <!-- Header -->
            <div class="mb-12">
                <h2 class="font-headline text-[1.75rem] font-semibold text-on-background mb-2">Student Health Records</h2>
                <div class="flex items-center gap-2 text-sm text-secondary font-body">
                    <span>Central Clinic</span>
                    <span class="material-symbols-outlined text-[4px] fill-current">circle</span>
                    <span>{{ $stats['active_files'] ?? 0 }} Active Files</span>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="grid grid-cols-12 gap-6 mb-12">
                <div class="col-span-12 md:col-span-8 bg-surface-container-lowest editorial-shadow rounded-xl p-8 flex items-end justify-between overflow-hidden relative group">
                    <div class="relative z-10">
                        <span class="block font-label text-[0.6875rem] font-bold text-secondary mb-4 tracking-widest uppercase">Visit Analytics</span>
                        <span class="block font-headline text-5xl font-bold text-on-surface mb-2">{{ $stats['weekly_visits'] ?? 0 }}</span>
                        <p class="text-tertiary font-semibold flex items-center gap-1">
                            <span class="material-symbols-outlined">trending_up</span> +12% from last week
                        </p>
                    </div>
                    <div class="relative z-10 h-24 w-48 flex items-end gap-1">
                        <!-- You can make these bars dynamic if needed; for now they're decorative -->
                        <div class="w-2 bg-primary/10 rounded-t-full h-[40%]"></div>
                        <div class="w-2 bg-primary/10 rounded-t-full h-[60%]"></div>
                        <div class="w-2 bg-primary/10 rounded-t-full h-[45%]"></div>
                        <div class="w-2 bg-primary/20 rounded-t-full h-[70%]"></div>
                        <div class="w-2 bg-primary/40 rounded-t-full h-[55%]"></div>
                        <div class="w-2 bg-primary/60 rounded-t-full h-[85%]"></div>
                        <div class="w-2 bg-primary rounded-t-full h-[100%]"></div>
                    </div>
                    <div class="absolute top-0 right-0 p-8 opacity-5 group-hover:opacity-10 transition-opacity">
                        <span class="material-symbols-outlined text-[120px]">monitoring</span>
                    </div>
                </div>
                <div class="col-span-12 md:col-span-4 bg-tertiary-container text-on-tertiary-container rounded-xl p-8 relative overflow-hidden">
                    <span class="block font-label text-[0.6875rem] font-bold mb-4 tracking-widest uppercase opacity-80">Urgent Notifications</span>
                    <div class="flex items-start gap-4">
                        <div class="bg-white/20 p-3 rounded-full">
                            <span class="material-symbols-outlined">notification_important</span>
                        </div>
                        <div>
                            <span class="block font-manrope text-xl font-bold">{{ $stats['urgent_notifications'] ?? 0 }} Students</span>
                            <span class="text-sm opacity-90">Pending allergy clearance</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Students Table Section -->
            <section class="bg-surface-container-low rounded-xl p-6 md:p-8">
                <!-- Search & Filters (built into the header already, but you can also have additional filters) -->
                <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
                    <div class="w-full md:w-1/2 relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline">search</span>
                        <form action="{{ route('nurse.records') }}" method="GET">
                            <input name="search" value="{{ request('search') }}" class="w-full pl-12 pr-4 py-4 bg-surface-container-lowest border-none rounded-xl focus:ring-4 focus:ring-surface-tint/10 transition-all text-sm editorial-shadow" placeholder="Search by name, grade, or allergy..." type="text" />
                        </form>
                    </div>
                    <div class="flex gap-3 w-full md:w-auto">
                        <button class="flex-1 md:flex-none bg-surface-container-high text-primary font-semibold py-4 px-6 rounded-xl flex items-center gap-2 hover:bg-surface-container-highest transition-colors">
                            <span class="material-symbols-outlined">filter_list</span> Filter
                        </button>
                        <button class="flex-1 md:flex-none bg-surface-container-high text-primary font-semibold py-4 px-6 rounded-xl flex items-center gap-2 hover:bg-surface-container-highest transition-colors">
                            <span class="material-symbols-outlined">download</span> Export
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-separate border-spacing-y-3">
                        <thead>
                            <tr class="text-outline font-label text-[0.6875rem] font-bold tracking-widest uppercase">
                                <th class="px-6 py-3">Student Identity</th>
                                <th class="px-6 py-3">Grade</th>
                                <th class="px-6 py-3">Blood Type</th>
                                <th class="px-6 py-3">Allergies</th>
                                <th class="px-6 py-3">Last Visit</th>
                                <th class="px-6 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($students as $student)
                                <tr class="bg-surface-container-lowest group hover:bg-blue-50/50 transition-all duration-300">
                                    <td class="px-6 py-5 rounded-l-xl">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center font-bold text-on-primary-fixed-variant">
                                                {{ strtoupper(substr($student->first_name, 0, 1).substr($student->last_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <span class="block font-manrope font-bold text-on-surface">{{ $student->full_name ?? $student->first_name.' '.$student->last_name }}</span>
                                                <span class="text-xs text-outline font-body">ID: #{{ $student->student_id }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 font-manrope font-bold text-on-surface">{{ $student->grade }}</td>
                                    <td class="px-6 py-5">
                                        <span class="bg-surface-container-highest px-3 py-1 rounded-full text-xs font-bold font-manrope">{{ $student->blood_type }}</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-wrap gap-1">
                                            @if($student->allergies && count($student->allergies) > 0)
                                                @foreach($student->allergies as $allergy)
                                                    <span class="bg-error-container text-on-error-container px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-tighter">{{ $allergy }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-tertiary text-xs font-semibold flex items-center gap-1">
                                                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                                    None Recorded
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 font-body text-sm text-secondary">
                                        {{ $student->last_visit ? optional($student->last_visit)->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td class="px-6 py-5 text-right rounded-r-xl">
                                        <a href="{{ route('nurse.records.show', $student) }}" class="p-2 hover:bg-primary-fixed rounded-lg transition-colors text-primary">
                                            <span class="material-symbols-outlined">more_vert</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-slate-400 text-sm">No students found. Adjust your search.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-8 flex justify-between items-center">
                    <span class="text-xs text-outline font-body">
                        Showing {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} entries
                    </span>
                    <div class="flex gap-2">
                        {{ $students->links() }}
                    </div>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="bg-slate-50 dark:bg-slate-950 w-full py-6 mt-auto border-t border-slate-100 dark:border-slate-900">
            <div class="flex flex-col md:flex-row justify-between items-center px-12 gap-4">
                <span class="font-manrope font-bold text-slate-400 dark:text-slate-600">© {{ date('Y') }} Clinical Serenity Management. All Rights Reserved.</span>
                <div class="flex gap-8 font-inter text-[10px] font-bold tracking-widest uppercase">
                    <a href="#" class="text-slate-400 hover:text-blue-500">Emergency Protocol</a>
                    <a href="#" class="text-slate-400 hover:text-blue-500">Privacy Policy</a>
                    <a href="#" class="text-slate-400 hover:text-blue-500">Compliance</a>
                </div>
            </div>
        </footer>
    </main>
</body>
</html>