<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Referrals | {{ config('app.name', 'Clinical Serenity') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // (paste your full color definition here – it's the same as previous views)
                        "on-primary-fixed-variant": "#00497e",
                        "surface-bright": "#f9f9ff",
                        // ... (all the colors you've been using)
                    },
                    borderRadius: {
                        DEFAULT: "0.125rem", lg: "0.25rem", xl: "0.5rem", full: "0.75rem"
                    },
                    fontFamily: {
                        headline: ["Manrope"], body: ["Inter"], label: ["Inter"]
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-manrope { font-family: 'Manrope', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen">

    <!-- Sidebar (Nurse Navigation) -->
    <aside class="h-screen w-72 fixed left-0 top-0 hidden md:flex flex-col bg-slate-50 dark:bg-slate-950 font-inter text-sm font-medium tracking-wide py-8 gap-1">
        <div class="px-8 mb-8">
            <h1 class="font-manrope font-bold text-blue-800 dark:text-blue-200 text-xl">Clinic Central</h1>
            <p class="text-[10px] text-slate-500 uppercase tracking-widest mt-1">Health Provider Portal</p>
        </div>
        <nav class="flex-1 flex flex-col gap-1 overflow-y-auto">
            <a href="{{ route('nurse.dashboard') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="{{ route('nurse.records') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">personal_injury</span> Patient Records
            </a>
            <a href="{{ route('nurse.appointments') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">calendar_month</span> Appointments
            </a>
            <a href="{{ route('nurse.referrals') }}" class="bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-xl mx-4 py-3 px-4 shadow-sm flex items-center gap-3">
                <span class="material-symbols-outlined">medical_information</span> Referrals
            </a>
            <a href="{{ route('nurse.medication') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">medication</span> Pharmacy
            </a>
            <a href="{{ route('nurse.reports') }}" class="text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all flex items-center gap-3">
                <span class="material-symbols-outlined">analytics</span> Reports
            </a>
        </nav>
        <div class="mt-auto px-4 flex flex-col gap-1 border-t border-slate-200 dark:border-slate-800 pt-6">
            <a href="#" class="text-slate-500 py-3 px-4 hover:text-blue-600 rounded-xl flex items-center gap-3">
                <span class="material-symbols-outlined">settings</span> Settings
            </a>
            <a href="#" class="text-slate-500 py-3 px-4 hover:text-blue-600 rounded-xl flex items-center gap-3">
                <span class="material-symbols-outlined">help</span> Support
            </a>
            <div class="mt-4 p-4 bg-white dark:bg-slate-900 rounded-2xl flex items-center gap-3">
                <img class="w-10 h-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/40' }}" />
                <div class="overflow-hidden">
                    <p class="font-bold text-xs truncate text-on-surface">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-slate-500 truncate">{{ Auth::user()->role_name ?? 'School Nurse' }}</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="md:ml-72 min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl sticky top-0 z-30 shadow-sm flex justify-between items-center w-full px-8 py-4 max-w-[1920px] mx-auto">
            <div class="flex items-center gap-6 flex-1">
                <h2 class="font-manrope font-bold text-blue-700 dark:text-blue-300 text-xl tracking-tight">{{ config('app.name', 'Clinical Serenity') }}</h2>
                <div class="hidden lg:flex relative w-full max-w-md">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                    <form action="{{ route('nurse.referrals') }}" method="GET" class="w-full">
                        <input name="search" value="{{ request('search') }}" class="w-full bg-surface-container-lowest border-none rounded-xl py-2 pl-10 pr-4 text-sm focus:ring-2 focus:ring-surface-tint/20 transition-all" placeholder="Search referrals or student ID..." type="text" />
                    </form>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('nurse.referrals.create') }}" class="bg-primary hover:bg-primary-container text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition-all flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined text-lg">add</span>
                    Create New Referral
                </a>
                <div class="h-6 w-px bg-slate-200 mx-2"></div>
                <button class="material-symbols-outlined text-slate-500 hover:text-blue-600 p-2 rounded-lg transition-all">notifications</button>
                <button class="material-symbols-outlined text-slate-500 hover:text-blue-600 p-2 rounded-lg transition-all">dark_mode</button>
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-bold text-on-surface">Nurse Portal</p>
                    <p class="text-[10px] text-slate-500">St. Jude's Academy</p>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <section class="p-8 flex-1">
            <div class="max-w-7xl mx-auto">
                <!-- Page Header -->
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                    <div>
                        <span class="text-blue-600 font-bold text-[10px] uppercase tracking-[0.2em]">Outbound Care</span>
                        <h3 class="font-manrope text-3xl font-bold text-on-surface mt-1">Student Referrals</h3>
                        <p class="text-slate-500 mt-2 max-w-lg">Manage and track outgoing specialist referrals for students requiring external medical attention or psychological support.</p>
                    </div>
                    <div class="flex gap-2">
                        <button class="bg-surface-container-high text-primary px-4 py-2 rounded-xl text-sm font-semibold flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">filter_list</span> Filter
                        </button>
                        <button class="bg-surface-container-high text-primary px-4 py-2 rounded-xl text-sm font-semibold flex items-center gap-2">
                            <span class="material-symbols-outlined text-lg">download</span> Export List
                        </button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                    <div class="bg-surface-container-lowest p-6 rounded-[2rem] shadow-sm border border-slate-100/50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                                <span class="material-symbols-outlined">send</span>
                            </div>
                            <span class="text-emerald-500 text-xs font-bold">+12%</span>
                        </div>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Total Active</p>
                        <p class="font-manrope text-4xl font-bold text-on-surface mt-1">{{ $stats['total_active'] ?? 0 }}</p>
                    </div>
                    <div class="bg-surface-container-lowest p-6 rounded-[2rem] shadow-sm border border-slate-100/50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                                <span class="material-symbols-outlined">hourglass_empty</span>
                            </div>
                            <span class="text-slate-400 text-xs font-bold">Stable</span>
                        </div>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Pending Appt</p>
                        <p class="font-manrope text-4xl font-bold text-on-surface mt-1">{{ $stats['pending_appt'] ?? 0 }}</p>
                    </div>
                    <div class="bg-surface-container-lowest p-6 rounded-[2rem] shadow-sm border border-slate-100/50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                                <span class="material-symbols-outlined">check_circle</span>
                            </div>
                            <span class="text-emerald-500 text-xs font-bold">+4%</span>
                        </div>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Completed</p>
                        <p class="font-manrope text-4xl font-bold text-on-surface mt-1">{{ $stats['completed'] ?? 0 }}</p>
                    </div>
                    <div class="bg-surface-container-lowest p-6 rounded-[2rem] shadow-sm border border-slate-100/50">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 bg-rose-50 rounded-xl flex items-center justify-center text-rose-600">
                                <span class="material-symbols-outlined">warning</span>
                            </div>
                            <span class="text-rose-500 text-xs font-bold">Urgent</span>
                        </div>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Urgent Cases</p>
                        <p class="font-manrope text-4xl font-bold text-on-surface mt-1">{{ $stats['urgent_cases'] ?? 0 }}</p>
                    </div>
                </div>

                <!-- Referrals Table -->
                <div class="bg-surface-container-lowest rounded-[2.5rem] shadow-sm overflow-hidden border border-slate-100/50">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/50">
                                    <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Student</th>
                                    <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Referred To</th>
                                    <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Reason / Diagnosis</th>
                                    <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                    <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest">Date Issued</th>
                                    <th class="px-8 py-5 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse ($referrals as $referral)
                                    @php
                                        $statusStyles = [
                                            'completed' => 'bg-tertiary-fixed text-on-tertiary-fixed-variant',
                                            'urgent'    => 'bg-error-container text-on-error-container',
                                            'pending'   => 'bg-secondary-container text-on-secondary-container',
                                            'draft'     => 'bg-surface-container-high text-primary',
                                        ];
                                        $status = strtolower($referral->status);
                                        $badgeClass = $statusStyles[$status] ?? 'bg-surface-container-high text-primary';
                                    @endphp
                                    <tr class="hover:bg-blue-50/30 transition-colors group">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-3">
                                                @if ($referral->student->avatar_url ?? false)
                                                    <img class="w-10 h-10 rounded-full object-cover" src="{{ $referral->student->avatar_url }}" alt="{{ $referral->student->name }}" />
                                                @else
                                                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-blue-700">
                                                        {{ strtoupper(substr($referral->student->first_name ?? '?', 0, 1).substr($referral->student->last_name ?? '?', 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <p class="font-bold text-sm text-on-surface">{{ $referral->student->name ?? 'Unknown' }}</p>
                                                    <p class="text-xs text-slate-500">ID: #{{ $referral->student->id ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <p class="font-semibold text-sm">{{ $referral->specialist_name }}</p>
                                            <p class="text-xs text-slate-500 italic">{{ $referral->clinic_name }}</p>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="max-w-xs">
                                                <p class="text-sm text-on-surface truncate">{{ Str::limit($referral->reason, 60) }}</p>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $badgeClass }}">
                                                {{ ucfirst($referral->status) }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-6">
                                            <p class="text-sm text-on-surface">{{ $referral->issued_at->format('M d, Y') }}</p>
                                        </td>
                                        <td class="px-8 py-6 text-right">
                                            <a href="{{ route('nurse.referrals.show', $referral) }}" class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">visibility</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-8 py-10 text-center text-slate-400 text-sm">
                                            No referrals found. Create the first one.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-8 py-6 border-t border-slate-50 flex items-center justify-between">
                        <p class="text-xs text-slate-500 font-medium">
                            Showing <span class="text-on-surface font-bold">{{ $referrals->firstItem() ?? 0 }} - {{ $referrals->lastItem() ?? 0 }}</span> of {{ $referrals->total() }} referrals
                        </p>
                        {{ $referrals->links() }}
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="w-full py-6 mt-auto bg-slate-50 dark:bg-slate-950 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center px-12 gap-4">
            <p class="font-manrope font-bold text-slate-400 text-[10px] uppercase tracking-widest">© {{ date('Y') }} Clinical Serenity Management. All Rights Reserved.</p>
            <div class="flex gap-8">
                <a href="#" class="text-[10px] font-bold uppercase text-slate-400 hover:text-blue-500 transition-colors">Emergency Protocol</a>
                <a href="#" class="text-[10px] font-bold uppercase text-slate-400 hover:text-blue-500 transition-colors">Privacy Policy</a>
                <a href="#" class="text-[10px] font-bold uppercase text-slate-400 hover:text-blue-500 transition-colors">Compliance</a>
            </div>
        </footer>
    </main>

    <!-- Mobile FAB -->
    <button class="md:hidden fixed bottom-6 right-6 w-14 h-14 bg-primary text-white rounded-full shadow-2xl flex items-center justify-center transition-transform hover:scale-105 active:scale-95 z-50">
        <span class="material-symbols-outlined text-3xl">add</span>
    </button>
</body>
</html>