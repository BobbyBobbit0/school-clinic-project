{{-- resources/views/doctor-dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-headline text-xl font-bold text-on-surface">
            Welcome back, {{ $user->first_name }}
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            {{ $todayDate->format('l, F jS') }} • You have 
            <strong class="text-primary">{{ $stats['pending_consults'] ?? 0 }}</strong> consultations pending for today.
        </p>
    </x-slot>

    <div class="p-8 max-w-[1600px] mx-auto space-y-10">
        
        {{-- Quick Actions --}}
        <div class="flex justify-end gap-3">
            <a href="{{ route('reports.weekly') }}" class="px-4 py-2 text-sm font-semibold bg-surface-container-high text-primary rounded-xl hover:brightness-95 transition-all">
                Generate Weekly Report
            </a>
            <a href="{{ route('protocols.emergency') }}" class="px-4 py-2 text-sm font-semibold bg-primary text-on-primary rounded-xl shadow-md hover:brightness-110 transition-all">
                Review Emergency Protocol
            </a>
        </div>

        {{-- Summary Bento Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['label' => 'Pending Consults', 'value' => $stats['pending_consults'] ?? 0, 'icon' => 'pending_actions', 'color' => 'blue', 'badge' => 'Priority'],
                ['label' => 'Prescriptions Written', 'value' => $stats['prescriptions_written'] ?? 0, 'icon' => 'pill', 'color' => 'emerald', 'badge' => 'Today'],
                ['label' => 'Follow-ups Needed', 'value' => $stats['follow_ups'] ?? 0, 'icon' => 'notification_important', 'color' => 'amber', 'badge' => 'Action Required'],
                ['label' => 'Students Referred', 'value' => $stats['students_referred'] ?? 0, 'icon' => 'group_add', 'color' => 'slate', 'badge' => 'Monthly'],
            ] as $card)
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant/15 shadow-sm group hover:border-primary/30 transition-all">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-{{ $card['color'] }}-50 text-{{ $card['color'] }}-600 rounded-lg">
                            <span class="material-symbols-outlined">{{ $card['icon'] }}</span>
                        </div>
                        <span class="text-[10px] font-bold text-{{ $card['color'] }}-600 bg-{{ $card['color'] }}-50 px-2 py-1 rounded-full uppercase">{{ $card['badge'] }}</span>
                    </div>
                    <p class="text-3xl font-bold font-headline text-on-surface">{{ $card['value'] }}</p>
                    <p class="text-sm font-medium text-slate-500 mt-1">{{ $card['label'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Main Interactive Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Consultations Column --}}
            <div class="lg:col-span-8 space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold font-headline text-on-surface flex items-center gap-2">
                        <span class="w-1 h-6 bg-primary rounded-full"></span>
                        Pending Doctor Consultations
                    </h3>
                    <a href="{{ route('doctor.consultations') }}" class="text-xs font-bold text-primary hover:underline uppercase tracking-wider">
                        View All Queue
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse ($pendingConsultations as $consultation)
                        @php
                            $urgency = strtolower($consultation->urgency ?? 'routine');
                            $borderColor = match($urgency) {
                                'high', 'urgent' => 'border-error',
                                'moderate', 'medium' => 'border-amber-400',
                                default => 'border-surface-container-highest'
                            };
                            $badgeClasses = match($urgency) {
                                'high', 'urgent' => 'bg-error-container text-on-error-container',
                                'moderate', 'medium' => 'bg-amber-50 text-amber-700',
                                default => 'bg-surface-container-high text-on-surface-variant'
                            };
                        @endphp
                        <div class="bg-surface-container-lowest p-5 rounded-2xl border-l-4 {{ $borderColor }} shadow-sm flex flex-col md:flex-row gap-6 items-start md:items-center">
                            <img class="w-14 h-14 rounded-full object-cover"
                                 src="{{ $consultation->student->avatar_url ?? 'https://placehold.co/56' }}"
                                 alt="{{ $consultation->student->name }}">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-1">
                                    <h4 class="font-bold text-on-surface">{{ $consultation->student->name }}</h4>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase {{ $badgeClasses }}">
                                        {{ ucfirst($urgency) }} Urgency
                                    </span>
                                </div>
                                <p class="text-sm text-slate-600 italic">"{{ $consultation->symptoms }}"</p>
                                <div class="flex items-center gap-4 mt-2">
                                    <span class="text-[11px] text-slate-400 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-xs">schedule</span> 
                                        {{ $consultation->created_at->diffForHumans() }}
                                    </span>
                                    <span class="text-[11px] text-slate-400 flex items-center gap-1">
                                        <span class="material-symbols-outlined text-xs">school</span> 
                                        {{ $consultation->student->grade_section ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex gap-2 w-full md:w-auto">
                                <a href="{{ route('students.history', $consultation->student) }}" 
                                   class="flex-1 md:flex-none px-4 py-2 text-xs font-bold text-primary bg-primary/5 rounded-lg hover:bg-primary/10 transition-colors">
                                    View History
                                </a>
                                <a href="{{ route('prescriptions.create', ['consultation' => $consultation->id]) }}" 
                                   class="flex-1 md:flex-none px-4 py-2 text-xs font-bold text-white bg-primary rounded-lg hover:brightness-110 shadow-sm transition-all">
                                    Write Prescription
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 text-slate-500">
                            <span class="material-symbols-outlined text-3xl">check_circle</span>
                            <p class="mt-2">No pending consultations. Great job!</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Right Stats & Analytics Column --}}
            <div class="lg:col-span-4 space-y-8">
                {{-- Weekly Chart --}}
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/15 shadow-sm">
                    <h4 class="font-bold font-headline text-on-surface mb-6">Visits per week</h4>
                    <div class="flex items-end gap-2 h-40 mb-4">
                        @foreach (['MON', 'TUE', 'WED', 'THU', 'FRI'] as $day)
                            <div class="flex-1 flex flex-col gap-1 items-center h-full justify-end">
                                <div class="w-full bg-primary/10 rounded-t-lg transition-all" 
                                     style="height: {{ $weeklyChart[$day]['telemed'] ?? 40 }}%" 
                                     title="Telemed"></div>
                                <div class="w-full bg-primary rounded-t-lg transition-all" 
                                     style="height: {{ $weeklyChart[$day]['clinic'] ?? 60 }}%" 
                                     title="Clinic"></div>
                                <span class="text-[9px] font-bold text-slate-400 mt-2">{{ $day }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-center gap-6 pt-4 border-t border-slate-50">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-primary rounded-full"></span>
                            <span class="text-[10px] font-medium text-slate-500">Clinic Visit</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-primary/30 rounded-full"></span>
                            <span class="text-[10px] font-medium text-slate-500">Telemed</span>
                        </div>
                    </div>
                </div>

                {{-- Clinical Alert Card (static for now, could be dynamic from settings) --}}
                <div class="bg-surface-container-lowest p-6 rounded-2xl border-2 border-tertiary shadow-lg relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-tertiary/5 rounded-full blur-2xl"></div>
                    <div class="relative z-10">
                        <div class="flex items-center gap-2 text-tertiary mb-3">
                            <span class="material-symbols-outlined text-xl">verified</span>
                            <h4 class="font-bold text-sm">Clinical Alert</h4>
                        </div>
                        <p class="text-sm font-semibold text-on-surface leading-tight">
                            {{ $healthAlert ?? 'School-wide Allergy Warning: Pollen counts are high today. Expect increased asthma inquiries.' }}
                        </p>
                        <a href="{{ route('resources.allergy') }}" class="mt-4 inline-block text-xs font-bold text-tertiary hover:underline">
                            Download Advice Sheet →
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabbed Section: Recent Prescriptions --}}
        <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/15 shadow-sm overflow-hidden">
            <div class="flex border-b border-slate-100">
                <button class="px-8 py-5 text-sm font-bold text-primary border-b-2 border-primary bg-primary/5">
                    Recent Prescriptions
                </button>
                <a href="{{ route('consultations.history') }}" class="px-8 py-5 text-sm font-semibold text-slate-500 hover:bg-slate-50 transition-colors">
                    Past Consultations
                </a>
                <a href="{{ route('lab-results.index') }}" class="px-8 py-5 text-sm font-semibold text-slate-500 hover:bg-slate-50 transition-colors">
                    Laboratory Results
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Date</th>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Student</th>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Medication</th>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</th>
                            <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse ($recentPrescriptions as $rx)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-8 py-4 text-xs font-medium text-slate-500">
                                    {{ $rx->created_at->format('M d, h:i A') }}
                                </td>
                                <td class="px-8 py-4">
                                    <span class="text-sm font-bold text-on-surface">{{ $rx->student->name }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $rx->student->grade_section ?? '' }}</span>
                                </td>
                                <td class="px-8 py-4">
                                    <span class="text-sm font-medium text-slate-600">{{ $rx->medication_name }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $rx->dosage_instructions }}</span>
                                </td>
                                <td class="px-8 py-4">
                                    <span class="px-2 py-1 text-[10px] font-bold rounded-full uppercase
                                        @if($rx->status === 'fulfilled') bg-emerald-50 text-tertiary
                                        @elseif($rx->status === 'pending') bg-amber-50 text-amber-600
                                        @else bg-slate-100 text-slate-600
                                        @endif">
                                        {{ ucfirst($rx->status) }}
                                    </span>
                                </td>
                                <td class="px-8 py-4 text-right">
                                    <a href="{{ route('prescriptions.print', $rx) }}" class="material-symbols-outlined text-slate-300 hover:text-primary transition-colors">
                                        print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-sm text-slate-400">No prescriptions recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($recentPrescriptions->hasMorePages())
                <div class="bg-slate-50/30 p-4 text-center">
                    <a href="{{ route('prescriptions.index') }}" class="text-xs font-bold text-primary hover:underline uppercase tracking-widest">
                        Load More History
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>