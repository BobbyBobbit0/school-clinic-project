<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Today's Appointments | {{ config('app.name', 'Clinical Serenity') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // include your full color palette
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
        }

        .signature-gradient {
            background: linear-gradient(135deg, #005ea1 0%, #2178c3 100%);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
        }
    </style>
</head>

<body class="bg-surface text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed">

    <!-- Sidebar (Nurse) -->
    <aside class="h-screen w-72 fixed left-0 top-0 hidden md:flex flex-col bg-slate-50 dark:bg-slate-950 py-8 gap-1">
        <div class="px-8 mb-10">
            <h1 class="font-manrope font-bold text-blue-800 dark:text-blue-200 text-2xl tracking-tight">Clinic Central
            </h1>
            <p class="font-inter text-sm font-medium tracking-wide text-slate-500">Health Provider Portal</p>
        </div>
        <nav class="flex flex-col gap-1 flex-grow">
            <a href="{{ route('nurse.dashboard') }}"
                class="flex items-center gap-3 text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a href="{{ route('nurse.records') }}"
                class="flex items-center gap-3 text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all">
                <span class="material-symbols-outlined">personal_injury</span> Patient Records
            </a>
            <a href="{{ route('nurse.appointments') }}"
                class="flex items-center gap-3 bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-xl mx-4 py-3 px-4 shadow-sm">
                <span class="material-symbols-outlined">calendar_month</span> Appointments
            </a>
            <a href="{{ route('nurse.referrals') }}"
                class="flex items-center gap-3 text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all">
                <span class="material-symbols-outlined">medical_information</span> Consultations
            </a>
            <a href="{{ route('nurse.medication') }}"
                class="flex items-center gap-3 text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all">
                <span class="material-symbols-outlined">medication</span> Pharmacy
            </a>
            <a href="{{ route('nurse.reports') }}"
                class="flex items-center gap-3 text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all">
                <span class="material-symbols-outlined">analytics</span> Reports
            </a>
        </nav>
        <div class="mt-auto border-t border-slate-200 dark:border-slate-800 pt-6 flex flex-col gap-1">
            <a href="#"
                class="flex items-center gap-3 text-slate-500 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all">
                <span class="material-symbols-outlined">settings</span> Settings
            </a>
            <a href="#"
                class="flex items-center gap-3 text-slate-500 mx-4 py-3 px-4 hover:text-blue-600 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all">
                <span class="material-symbols-outlined">help</span> Support
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="md:ml-72 min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl sticky top-0 z-30 shadow-sm">
            <div class="flex justify-between items-center w-full px-8 py-4 max-w-[1920px] mx-auto">
                <div class="flex items-center gap-8">
                    <span
                        class="text-xl font-bold font-manrope text-blue-700 dark:text-blue-300">{{ config('app.name', 'Clinical Serenity') }}</span>
                    <div class="hidden lg:flex items-center bg-surface-container-low px-4 py-2 rounded-full w-96 gap-3">
                        <span class="material-symbols-outlined text-outline">search</span>
                        <input class="bg-transparent border-none focus:ring-0 text-sm w-full"
                            placeholder="Search student records..." type="text" />
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <span class="text-blue-600 dark:text-blue-400 font-manrope font-semibold">Nurse Portal</span>
                    <div class="flex items-center gap-4">
                        <button class="p-2 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg"><span
                                class="material-symbols-outlined text-slate-500">notifications</span></button>
                        <button class="p-2 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg"><span
                                class="material-symbols-outlined text-slate-500">dark_mode</span></button>
                        <img alt="User profile"
                            class="w-10 h-10 rounded-full object-cover ring-2 ring-surface-container-high"
                            src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/100' }}" />
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="p-8 lg:p-12 flex-grow">
            <!-- Header -->
            <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h2 class="font-headline text-[1.75rem] font-semibold text-on-surface leading-tight">Today's
                        Appointments</h2>
                    <p class="font-body text-on-surface-variant mt-1">
                        Managing {{ $stats['total_scheduled'] ?? 0 }} scheduled check-ups for
                        {{ \Carbon\Carbon::parse($today)->format('M d, Y') }}
                    </p>
                </div>
                <button
                    class="signature-gradient text-on-primary font-semibold py-3 px-6 rounded-xl flex items-center gap-2 shadow-lg hover:shadow-xl transition-all active:scale-95">
                    <span class="material-symbols-outlined">add</span> New Appointment
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/15">
                    <span class="text-xs uppercase tracking-widest text-outline block mb-2">Total Scheduled</span>
                    <div class="flex items-baseline gap-2">
                        <span
                            class="font-headline text-[2.5rem] font-bold text-primary">{{ $stats['total_scheduled'] ?? 0 }}</span>
                        <span class="text-tertiary text-sm flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">trending_up</span> +15%
                        </span>
                    </div>
                </div>
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/15">
                    <span class="text-xs uppercase tracking-widest text-outline block mb-2">Currently Waiting</span>
                    <div class="flex items-baseline gap-2">
                        <span
                            class="font-headline text-[2.5rem] font-bold text-on-surface">{{ $stats['currently_waiting'] ?? 0 }}</span>
                        <span class="text-on-surface-variant text-sm">Avg wait: {{ $stats['avg_wait'] ?? 0 }} min</span>
                    </div>
                </div>
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant/15">
                    <span class="text-xs uppercase tracking-widest text-outline block mb-2">Completed Today</span>
                    <div class="flex items-baseline gap-2">
                        <span
                            class="font-headline text-[2.5rem] font-bold text-tertiary">{{ $stats['completed_today'] ?? 0 }}</span>
                        <span class="text-on-surface-variant text-sm">Target: {{ $stats['target'] ?? 20 }}</span>
                    </div>
                </div>
            </div>

            <!-- Appointment Cards -->
            <div class="space-y-4">
                @forelse ($appointments as $appointment)
                    @php
                        $status = strtolower($appointment->status);
                        $borderColor = match ($status) {
                            'checked-in' => 'border-error',
                            'waiting' => 'border-primary',
                            default => ''
                        };
                        $statusBadge = match ($status) {
                            'checked-in' => 'bg-error-container text-on-error-container',
                            'waiting' => 'bg-surface-container text-on-secondary-container',
                            'completed' => 'bg-tertiary-fixed text-on-tertiary-fixed',
                            default => 'bg-surface-container text-on-secondary-container'
                        };
                        $isCompleted = $status === 'completed';
                    @endphp

                    <div
                        class="bg-surface-container-lowest p-6 rounded-xl flex flex-col lg:flex-row items-start lg:items-center gap-6 border-l-4 {{ $borderColor }} {{ $isCompleted ? 'opacity-75' : '' }}">
                        <!-- Time -->
                        <div class="lg:w-24 flex-shrink-0">
                            <span
                                class="font-headline text-xl font-bold {{ $isCompleted ? 'text-outline' : 'text-primary' }}">
                                {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('h:i') }}
                            </span>
                            <span class="block text-xs uppercase tracking-widest text-outline">
                                {{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('A') }}
                            </span>
                        </div>

                        <!-- Student Info -->
                        <div class="flex items-center gap-4 flex-grow">
                            <div
                                class="h-12 w-12 rounded-full overflow-hidden bg-surface-container-high {{ $isCompleted ? 'grayscale' : '' }}">
                                <img alt="{{ $appointment->student->name ?? 'Student' }}" class="w-full h-full object-cover"
                                    src="{{ $appointment->student->avatar_url ?? 'https://placehold.co/48' }}" />
                            </div>
                            <div>
                                <h4
                                    class="font-manrope font-semibold text-lg {{ $isCompleted ? 'text-outline' : 'text-on-surface' }}">
                                    {{ $appointment->student->name ?? 'Unknown' }}
                                </h4>
                                <p class="text-sm text-on-surface-variant">
                                    {{ $appointment->student->grade_section ?? 'N/A' }} • Room
                                    {{ $appointment->student->room ?? '?' }}
                                </p>
                            </div>
                        </div>

                        <!-- Reason -->
                        <div class="flex-grow max-w-md">
                            <span class="text-[10px] uppercase tracking-widest text-outline block mb-1">Reason for
                                Visit</span>
                            <p class="text-sm {{ $isCompleted ? 'text-outline' : 'text-on-surface' }}">
                                {{ $appointment->reason }}
                            </p>
                        </div>

                        <!-- Status & Actions -->
                        <div class="flex items-center gap-6">
                            <div
                                class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest {{ $statusBadge }}">
                                {{ ucfirst($status) }}
                            </div>

                            @if(!$isCompleted)
                                <div class="flex gap-2">
                                    @if($status === 'waiting')
                                        <form action="{{ route('nurse.appointments.checkin', $appointment) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-primary text-on-primary px-4 py-2 rounded-xl text-sm font-semibold hover:bg-primary-container transition-colors">
                                                Check-in
                                            </button>
                                        </form>
                                    @elseif($status === 'checked-in')
                                        <form action="{{ route('nurse.appointments.complete', $appointment) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-tertiary text-on-tertiary px-4 py-2 rounded-xl text-sm font-semibold hover:bg-tertiary-container transition-colors">
                                                Mark Completed
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @else
                                <div class="w-[124px]"></div> <!-- spacer to maintain layout -->
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-slate-500">
                        <span class="material-symbols-outlined text-4xl">event_busy</span>
                        <p class="mt-2">No appointments scheduled for today.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-slate-50 dark:bg-slate-950 w-full py-6 mt-auto border-t border-slate-100">
            <div class="flex flex-col md:flex-row justify-between items-center px-12 gap-4">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <span
                        class="font-manrope font-bold text-slate-400 dark:text-slate-600">{{ config('app.name', 'Clinical Serenity') }}</span>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">© {{ date('Y') }} All
                        Rights Reserved.</span>
                </div>
                <div class="flex gap-6">
                    <a href="#"
                        class="text-[10px] font-bold uppercase tracking-widest text-slate-400 hover:text-blue-500">Emergency
                        Protocol</a>
                    <a href="#"
                        class="text-[10px] font-bold uppercase tracking-widest text-slate-400 hover:text-blue-500">Privacy
                        Policy</a>
                    <a href="#"
                        class="text-[10px] font-bold uppercase tracking-widest text-slate-400 hover:text-blue-500">Compliance</a>
                </div>
            </div>
        </footer>
    </main>

    <!-- FAB for quick access -->
    <button
        class="fixed bottom-10 right-10 signature-gradient h-16 w-16 rounded-full flex items-center justify-center text-on-primary shadow-2xl hover:scale-110 active:scale-95 transition-all z-40">
        <span class="material-symbols-outlined text-3xl">medical_services</span>
    </button>
</body>

</html>