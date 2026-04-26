@extends('layouts.dashboard') {{-- Assuming a dashboard layout with sidebar, header, footer --}}

@section('title', 'Consultation Requests | Clinical Serenity')

@section('content')
<div class="flex-1 md:ml-72 min-h-screen flex flex-col">
    <!-- TopAppBar (Shared Component) -->
    <header class="bg-white/80 backdrop-blur-xl docked full-width top-0 sticky z-40 shadow-sm tonal-shift-bottom bg-slate-50/50">
        <div class="flex justify-between items-center w-full px-8 py-4 max-w-[1920px] mx-auto">
            <div class="flex items-center gap-8">
                <h2 class="text-xl font-bold font-manrope text-blue-700 dark:text-blue-300">Consultation Requests</h2>
                <div class="hidden lg:flex items-center bg-surface-container-low px-4 py-2 rounded-full w-96">
                    <span class="material-symbols-outlined text-slate-400 text-sm mr-2">search</span>
                    <form action="{{ route('consultations.index') }}" method="GET" class="w-full">
                        <input class="bg-transparent border-none focus:ring-0 text-sm w-full placeholder:text-slate-400"
                               placeholder="Search students or records..." type="text" name="search" value="{{ request('search') }}">
                    </form>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden md:flex items-center gap-4 border-r border-slate-200 pr-4 mr-2">
                    <button class="text-slate-500 hover:text-blue-600 transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
                    <button class="text-slate-500 hover:text-blue-600 transition-colors">
                        <span class="material-symbols-outlined">dark_mode</span>
                    </button>
                </div>
                <div class="flex items-center gap-3 cursor-pointer group">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-manrope font-semibold tracking-tight text-blue-600">{{ $user->role_name ?? 'Nurse Portal' }}</p>
                        <p class="text-[10px] text-slate-500 font-medium">{{ $user->name }}</p>
                    </div>
                    <img alt="User profile"
                         class="w-10 h-10 rounded-full object-cover ring-2 ring-blue-50 group-hover:ring-blue-100 transition-all"
                         src="{{ $user->profile_photo_url ?? 'https://placehold.co/100' }}">
                </div>
            </div>
        </div>
    </header>

    <!-- Page Body -->
    <section class="p-8 max-w-[1400px] w-full mx-auto">
        <!-- Dashboard Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-tertiary/10 relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-label-sm uppercase tracking-widest text-slate-500 mb-2 font-bold">Waiting Patients</p>
                    <h3 class="font-headline text-4xl font-bold text-on-background">{{ str_pad($stats['waiting_patients'] ?? 0, 2, '0', STR_PAD_LEFT) }}</h3>
                    <p class="text-xs text-tertiary mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">trending_up</span>
                        {{ $stats['waiting_trend'] ?? '2 more than usual' }}
                    </p>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-label-sm uppercase tracking-widest text-slate-500 mb-2 font-bold">Avg. Wait Time</p>
                    <h3 class="font-headline text-4xl font-bold text-on-background">{{ $stats['avg_wait_time'] ?? '12m' }}</h3>
                    <p class="text-xs text-slate-400 mt-2">Target: under 15m</p>
                </div>
            </div>
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border-l-4 border-error relative overflow-hidden">
                <div class="relative z-10">
                    <p class="text-label-sm uppercase tracking-widest text-slate-500 mb-2 font-bold">Urgent Cases</p>
                    <h3 class="font-headline text-4xl font-bold text-error">{{ str_pad($stats['urgent_cases'] ?? 0, 2, '0', STR_PAD_LEFT) }}</h3>
                    <p class="text-xs text-error mt-2 font-semibold">Immediate attention required</p>
                </div>
            </div>
        </div>

        <!-- Active Queue Header -->
        <div class="flex flex-col gap-8">
            <div class="flex items-center justify-between">
                <h3 class="font-headline text-2xl font-bold text-on-background">Active Queue</h3>
                <div class="flex gap-2">
                    <button class="bg-white px-4 py-2 rounded-lg text-sm font-medium text-slate-600 border border-slate-100 hover:bg-slate-50 transition-colors">
                        Filter: All Urgency
                    </button>
                    <button class="bg-white px-4 py-2 rounded-lg text-sm font-medium text-slate-600 border border-slate-100 hover:bg-slate-50 transition-colors">
                        Sort: Time
                    </button>
                </div>
            </div>

            <!-- Request Cards Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                @forelse ($consultationRequests as $request)
                    @php
                        $urgency = strtolower($request->urgency ?? 'routine');
                        $borderColor = match($urgency) {
                            'urgent' => 'border-error',
                            'moderate' => 'border-amber-400',
                            default => 'border-tertiary-container'
                        };
                        $badgeClasses = match($urgency) {
                            'urgent' => 'bg-error-container text-on-error-container',
                            'moderate' => 'bg-amber-100 text-amber-700',
                            default => 'bg-tertiary-fixed text-on-tertiary-fixed-variant'
                        };
                    @endphp
                    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm flex flex-col md:flex-row gap-6 border-l-4 {{ $borderColor }} hover:shadow-md transition-shadow group">
                        <div class="flex-shrink-0">
                            <img alt="{{ $request->student->name }}"
                                 class="w-20 h-20 rounded-xl object-cover grayscale group-hover:grayscale-0 transition-all"
                                 src="{{ $request->student->avatar_url ?? 'https://placehold.co/80x80' }}">
                        </div>
                        <div class="flex-1 flex flex-col justify-between">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4 class="font-headline text-lg font-bold text-on-background">{{ $request->student->name }}</h4>
                                    <p class="text-xs text-slate-400 font-medium">
                                        {{ $request->student->grade_section }} • Student ID: #{{ $request->student->id }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 {{ $badgeClasses }} text-[10px] font-bold uppercase tracking-widest rounded-full">
                                    {{ ucfirst($urgency) }}
                                </span>
                            </div>
                            <div class="mb-4">
                                <p class="text-sm text-on-surface-variant font-medium">Symptoms:</p>
                                <p class="text-sm text-slate-600">{{ $request->symptoms }}</p>
                            </div>
                            <div class="flex items-center gap-4 text-xs text-slate-400">
                                <div class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">schedule</span>
                                    Requested {{ $request->created_at->diffForHumans() }}
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="material-symbols-outlined text-sm">location_on</span>
                                    {{ $request->location }}
                                </div>
                            </div>
                        </div>
                        <div class="flex md:flex-col justify-end gap-2 md:w-32">
                            <form action="{{ route('consultations.accept', $request) }}" method="POST">
                                @csrf
                                <button class="w-full py-2 bg-primary-container text-on-primary-container text-xs font-bold rounded-lg hover:opacity-90 transition-opacity">Accept</button>
                            </form>
                            <a href="{{ route('consultations.show', $request) }}"
                               class="flex-1 py-2 bg-surface-container-high text-on-secondary-container text-xs font-bold rounded-lg hover:bg-slate-200 transition-colors text-center">Details</a>
                            <form action="{{ route('consultations.decline', $request) }}" method="POST">
                                @csrf
                                <button class="w-full py-2 text-error text-xs font-bold hover:bg-error-container/20 rounded-lg transition-colors">Decline</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-12 text-slate-500">
                        <span class="material-symbols-outlined text-4xl">sentiment_satisfied</span>
                        <p class="mt-2">No pending consultation requests.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recently Processed -->
        <div class="mt-16 bg-surface-container/30 rounded-2xl p-8">
            <div class="flex items-center gap-3 mb-6">
                <span class="material-symbols-outlined text-blue-600">history</span>
                <h3 class="font-headline text-xl font-bold text-on-background">Processed Today</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @forelse ($processedToday as $item)
                    <div class="bg-white/50 backdrop-blur p-4 rounded-xl flex items-center gap-4 border border-white/40">
                        <div class="w-2 h-2 rounded-full {{ $item->status === 'accepted' ? 'bg-tertiary' : 'bg-slate-300' }}"></div>
                        <div>
                            <p class="text-sm font-bold">{{ $item->student->name }}</p>
                            <p class="text-[10px] text-slate-400">
                                {{ ucfirst($item->status) }} {{ $item->processed_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No processed consultations yet today.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer (Shared Component) -->
    <footer class="w-full py-6 mt-auto bg-slate-50 dark:bg-slate-950 tonal-shift-top border-t border-slate-100 dark:border-slate-900 font-inter text-[10px] font-bold tracking-widest uppercase">
        <div class="flex flex-col md:flex-row justify-between items-center px-12 gap-4">
            <span class="font-manrope font-bold text-slate-400 dark:text-slate-600">© {{ date('Y') }} Clinical Serenity Management. All Rights Reserved.</span>
            <div class="flex gap-6">
                <a class="text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100" href="#">Emergency Protocol</a>
                <a class="text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100" href="#">Privacy Policy</a>
                <a class="text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100" href="#">Compliance</a>
            </div>
        </div>
    </footer>
</div>

<!-- Floating Action Button (only on dashboard) -->
<button class="fixed bottom-8 right-8 w-14 h-14 primary-gradient text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-105 transition-transform z-50">
    <span class="material-symbols-outlined">add</span>
</button>
@endsection