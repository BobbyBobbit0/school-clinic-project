<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name', 'Clinical Serenity') }} | Patient Portal</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        // include your full color config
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
            vertical-align: middle;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
        .primary-gradient {
            background: linear-gradient(135deg, #005ea1 0%, #2178c3 100%);
        }
    </style>
</head>
<body class="bg-surface font-body text-on-surface antialiased">

    <!-- Sidebar -->
    <aside class="h-screen w-64 fixed left-0 top-0 hidden md:flex flex-col bg-slate-50 py-6 gap-2 font-inter text-sm font-medium">
        <div class="px-6 mb-8">
            <h1 class="font-headline font-bold text-blue-800 text-xl tracking-tight">Clinic Central</h1>
            <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold">Student Portal</p>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a href="{{ route('student.profile') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-50 text-blue-700 rounded-xl mx-2 scale-98 active:scale-95 transition-transform">
                <span class="material-symbols-outlined">dashboard</span> My Info
            </a>
            <a href="{{ route('student.records') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 mx-2 hover:bg-slate-200/50 rounded-xl transition-all">
                <span class="material-symbols-outlined">medical_services</span> Health Records
            </a>
            <a href="{{ route('student.appointments') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 mx-2 hover:bg-slate-200/50 rounded-xl transition-all">
                <span class="material-symbols-outlined">event</span> Appointments
            </a>
            <a href="{{ route('student.reminders') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 mx-2 hover:bg-slate-200/50 rounded-xl transition-all">
                <span class="material-symbols-outlined">notifications</span> Medication Reminders
            </a>
        </nav>
        <div class="px-6 mt-auto space-y-4">
            <a href="{{ route('student.request') }}" class="w-full py-3 px-4 primary-gradient text-white rounded-xl font-headline font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-blue-500/20 active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-sm">add</span> Request Appointment
            </a>
            <div class="pt-4 border-t border-slate-200/50">
                <a href="#" class="flex items-center gap-3 px-2 py-2 text-slate-500 hover:text-blue-600 transition-colors">
                    <span class="material-symbols-outlined text-xl">settings</span>
                    <span class="text-xs">Settings</span>
                </a>
            </div>
        </div>
    </aside>

    <main class="md:ml-64 min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-lg border-b border-slate-100/50 shadow-sm flex justify-between items-center w-full px-8 py-4">
            <div class="flex items-center gap-4">
                <h2 class="font-headline font-semibold tracking-tight text-xl text-on-surface">Patient Portal</h2>
            </div>
            <div class="flex items-center gap-6">
                <div class="hidden sm:flex items-center gap-2 text-slate-500 bg-slate-50 px-4 py-2 rounded-full">
                    <span class="material-symbols-outlined text-lg">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-sm w-40" placeholder="Search records..." type="text" />
                </div>
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-slate-500 hover:text-primary cursor-pointer">notifications</span>
                    <span class="material-symbols-outlined text-slate-500 hover:text-primary cursor-pointer">dark_mode</span>
                    <div class="w-8 h-8 rounded-full bg-primary-fixed overflow-hidden">
                        <img alt="Profile" class="w-full h-full object-cover"
                             src="{{ Auth::user()->profile_photo_url ?? 'https://placehold.co/100' }}" />
                    </div>
                </div>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto w-full space-y-12">
            <!-- Profile Section -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-8">
                    <!-- Profile Card -->
                    <div class="relative overflow-hidden bg-surface-container-lowest rounded-[2rem] p-8 shadow-sm">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full -mr-20 -mt-20 opacity-50 blur-3xl"></div>
                        <div class="relative flex flex-col md:flex-row items-center md:items-end gap-8">
                            <div class="relative">
                                <div class="w-40 h-40 rounded-3xl overflow-hidden ring-8 ring-surface-container-low">
                                    <img alt="{{ $student->name }}" class="w-full h-full object-cover"
                                         src="{{ $student->avatar_url ?? 'https://placehold.co/160' }}" />
                                </div>
                                <div class="absolute -bottom-2 -right-2 bg-tertiary text-on-tertiary px-3 py-1 rounded-full text-[10px] font-bold tracking-widest uppercase">
                                    Active
                                </div>
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <span class="text-xs font-bold text-primary tracking-[0.2em] uppercase">Student Profile</span>
                                <h1 class="text-4xl md:text-5xl font-headline font-bold text-on-surface mt-2 mb-4">{{ $student->name }}</h1>
                                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                                    <div class="flex items-center gap-2 bg-surface-container px-4 py-2 rounded-2xl">
                                        <span class="material-symbols-outlined text-primary text-lg">school</span>
                                        <span class="text-sm font-semibold text-on-surface-variant">{{ $student->grade_section ?? 'N/A' }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 bg-surface-container px-4 py-2 rounded-2xl border-2 border-primary-container/20">
                                        <span class="material-symbols-outlined text-error text-lg">bloodtype</span>
                                        <span class="text-sm font-bold text-on-surface">Type {{ $student->blood_type ?? '?' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Allergy & Health Status Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($allergies && count($allergies) > 0)
                            @foreach($allergies as $allergy)
                                <div class="bg-surface-container-lowest p-6 rounded-[2rem] border-l-4 border-error shadow-sm">
                                    <div class="flex items-start justify-between mb-4">
                                        <div>
                                            <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider">Known Allergy</h3>
                                            <p class="text-2xl font-headline font-bold text-on-surface mt-1">{{ $allergy->name }}</p>
                                        </div>
                                        <div class="bg-error-container p-3 rounded-2xl">
                                            <span class="material-symbols-outlined text-error">warning</span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-on-surface-variant leading-relaxed">{{ $allergy->protocol ?? 'Emergency Protocol: Administer EpiPen and contact emergency services immediately.' }}</p>
                                </div>
                            @endforeach
                        @else
                            <div class="bg-surface-container-lowest p-6 rounded-[2rem] border-l-4 border-tertiary shadow-sm">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider">Allergies</h3>
                                        <p class="text-2xl font-headline font-bold text-on-surface mt-1">None</p>
                                    </div>
                                    <div class="bg-tertiary-fixed p-3 rounded-2xl">
                                        <span class="material-symbols-outlined text-tertiary">check_circle</span>
                                    </div>
                                </div>
                                <p class="text-xs text-on-surface-variant leading-relaxed">No known allergies on record.</p>
                            </div>
                        @endif

                        <div class="bg-surface-container-lowest p-6 rounded-[2rem] border-l-4 border-tertiary shadow-sm">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider">Health Status</h3>
                                    <p class="text-2xl font-headline font-bold text-on-surface mt-1">{{ $healthStatus }}</p>
                                </div>
                                <div class="bg-tertiary-fixed p-3 rounded-2xl">
                                    <span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                </div>
                            </div>
                            <p class="text-xs text-on-surface-variant leading-relaxed">Last physical: {{ $student->last_physical ?? 'Not recorded' }}.</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Reminders & Booking -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-surface-container-high rounded-[2rem] p-6">
                        <h3 class="font-headline font-bold text-on-surface text-lg mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">medication</span> Reminders
                        </h3>
                        <div class="space-y-4">
                            @forelse($reminders as $reminder)
                                <div class="bg-white/60 backdrop-blur-sm p-4 rounded-2xl flex gap-4 items-center {{ $reminder->time_passed ? 'opacity-60' : '' }}">
                                    <div class="w-12 h-12 {{ $reminder->time_passed ? 'bg-slate-100' : 'bg-primary-container/20' }} rounded-xl flex items-center justify-center font-bold {{ $reminder->time_passed ? 'text-slate-400' : 'text-primary' }}">
                                        {{ $reminder->scheduled_time->format('H:i') }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-on-surface">{{ $reminder->medication_name }}</p>
                                        <p class="text-[10px] text-slate-500 uppercase">{{ $reminder->dosage }} • {{ $reminder->frequency }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500">No medication reminders set.</p>
                            @endforelse
                        </div>
                        @if(count($reminders) > 0)
                            <button class="w-full mt-6 py-2 text-xs font-bold text-primary hover:bg-white/40 rounded-lg transition-colors">View All Schedule</button>
                        @endif
                    </div>
                    <div class="bg-primary p-8 rounded-[2rem] text-white relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16 group-hover:scale-110 transition-transform"></div>
                        <h3 class="font-headline font-bold text-xl mb-2">Need a checkup?</h3>
                        <p class="text-sm text-blue-100 mb-6 leading-relaxed">Book a consultation with our campus nurse in just a few taps.</p>
                        <a href="{{ route('student.request') }}" class="bg-white text-primary px-6 py-3 rounded-xl font-bold text-sm shadow-xl active:scale-95 transition-transform inline-block">
                            Book Now
                        </a>
                    </div>
                </div>
            </section>

            <!-- Past Consultations -->
            <section class="space-y-8">
                <div class="flex items-end justify-between px-2">
                    <div>
                        <span class="text-xs font-bold text-slate-500 tracking-[0.2em] uppercase">Clinical History</span>
                        <h2 class="text-3xl font-headline font-bold text-on-surface mt-1">Past Consultations</h2>
                    </div>
                    <button class="flex items-center gap-2 text-primary font-bold text-sm hover:underline">
                        Download All Records
                        <span class="material-symbols-outlined text-lg">download</span>
                    </button>
                </div>
                <div class="grid grid-cols-1 gap-4">
                    @forelse($consultations as $consultation)
                        <div class="bg-surface-container-lowest p-8 rounded-[2.5rem] shadow-sm flex flex-col md:flex-row gap-8 items-start hover:shadow-md transition-shadow">
                            <div class="flex flex-col items-center justify-center bg-slate-50 px-6 py-4 rounded-3xl min-w-[120px]">
                                <span class="text-xs font-bold text-slate-400 uppercase">{{ $consultation->created_at->format('M') }}</span>
                                <span class="text-3xl font-headline font-bold text-on-surface">{{ $consultation->created_at->format('d') }}</span>
                                <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $consultation->created_at->format('Y') }}</span>
                            </div>
                            <div class="flex-1 space-y-4">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h4 class="text-lg font-bold text-on-surface">{{ $consultation->diagnosis ?? 'Consultation' }}</h4>
                                    <span class="{{ $consultation->severity === 'urgent' ? 'bg-error-container text-error' : 'bg-blue-50 text-blue-600' }} text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                        {{ $consultation->type ?? 'General' }}
                                    </span>
                                </div>
                                <div class="space-y-2">
                                    <p class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                                        <span class="material-symbols-outlined text-sm">stethoscope</span>
                                        {{ $consultation->prescriber_type === 'doctor' ? 'Doctor' : 'Nurse' }} Notes
                                    </p>
                                    <p class="text-sm text-on-surface-variant leading-relaxed">{{ Str::limit($consultation->notes, 150) }}</p>
                                </div>
                                <div class="flex flex-wrap gap-2 pt-2">
                                    @if($consultation->medications->count() > 0)
                                        @foreach($consultation->medications as $med)
                                            <div class="bg-surface-container px-3 py-1.5 rounded-xl flex items-center gap-2">
                                                <span class="material-symbols-outlined text-xs text-primary">pill</span>
                                                <span class="text-[11px] font-semibold text-on-surface-variant">{{ $med->name }} ({{ $med->dosage }})</span>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <div class="flex md:flex-col items-center gap-2 min-w-[140px]">
                                @if($consultation->prescriber)
                                    <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden ring-2 ring-white">
                                        <img alt="{{ $consultation->prescriber->name }}" class="w-full h-full object-cover"
                                             src="{{ $consultation->prescriber->profile_photo_url ?? 'https://placehold.co/40' }}" />
                                    </div>
                                    <div class="text-center md:text-left">
                                        <p class="text-xs font-bold text-on-surface">{{ $consultation->prescriber->name }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $consultation->prescriber->role_name ?? 'Clinician' }}</p>
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400">Unknown</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-surface-container-lowest p-10 rounded-[2.5rem] text-center text-slate-400">
                            No past consultations found.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="w-full py-8 mt-auto bg-slate-100 flex flex-col md:flex-row justify-between items-center px-12 gap-4 font-inter text-xs tracking-wide uppercase">
            <div class="flex items-center gap-2">
                <span class="font-headline font-bold text-slate-800">{{ config('app.name', 'Clinical Serenity') }}</span>
                <span class="text-slate-400">|</span>
                <span class="text-slate-500">© {{ date('Y') }} Management. All Rights Reserved.</span>
            </div>
            <div class="flex gap-8 text-slate-500">
                <a href="#" class="hover:text-blue-500">Emergency Hotline</a>
                <a href="#" class="hover:text-blue-500">Privacy Policy</a>
                <a href="#" class="hover:text-blue-500">Clinic Terms</a>
            </div>
        </footer>
    </main>
    <!-- Mobile bottom nav -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white shadow-2xl flex justify-around p-4 z-50 border-t border-slate-100">
        <a href="{{ route('student.profile') }}" class="text-primary"><span class="material-symbols-outlined">dashboard</span></a>
        <a href="{{ route('student.records') }}" class="text-slate-400"><span class="material-symbols-outlined">medical_services</span></a>
        <a href="{{ route('student.request') }}" class="bg-primary text-white p-3 rounded-full -mt-8 shadow-lg"><span class="material-symbols-outlined">add</span></a>
        <a href="{{ route('student.appointments') }}" class="text-slate-400"><span class="material-symbols-outlined">event</span></a>
        <a href="{{ route('student.reminders') }}" class="text-slate-400"><span class="material-symbols-outlined">notifications</span></a>
    </div>
</body>
</html>