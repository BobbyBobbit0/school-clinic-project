<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ config('app.name', 'Clinical Serenity') }} - Nurse Reports</title>
    
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: { extend: { colors: { /* Your custom colors kept here */ "primary": "#005ea1", "surface": "#f9f9ff" } } }
        }
    </script>
</head>

<body class="bg-surface text-on-surface min-h-screen flex">
    <aside class="h-screen w-72 fixed left-0 top-0 hidden md:flex flex-col bg-slate-50 dark:bg-slate-950 border-r border-slate-100 dark:border-slate-900">
        <div class="flex flex-col h-full py-8">
            <nav class="flex-1 space-y-1">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : 'text-slate-500' }} mx-4 py-3 px-4 flex items-center gap-3 rounded-xl transition-all">
                    <span class="material-symbols-outlined">dashboard</span> Dashboard
                </a>
                <a href="{{ route('patients.index') }}" class="text-slate-500 mx-4 py-3 px-4 flex items-center gap-3 hover:bg-white rounded-xl">
                    <span class="material-symbols-outlined">personal_injury</span> Patient Records
                </a>
                <a href="{{ route('reports.index') }}" class="bg-blue-50 text-blue-700 rounded-xl mx-4 py-3 px-4 shadow-sm flex items-center gap-3">
                    <span class="material-symbols-outlined">analytics</span> Reports
                </a>
            </nav>
        </div>
    </aside>

    <main class="flex-1 md:ml-72 flex flex-col min-h-screen">
        <header class="bg-white/80 backdrop-blur-xl sticky top-0 z-40 border-b border-slate-50">
            <div class="flex justify-between items-center px-8 py-4">
                <div class="flex items-center gap-8">
                    <span class="text-xl font-bold font-manrope text-blue-700">Clinical Serenity</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-primary-fixed">
                        <img src="{{ auth()->user()->profile_photo_url ?? asset('images/default-avatar.png') }}" alt="Profile">
                    </div>
                </div>
            </div>
        </header>

        <section class="p-8 space-y-8 flex-1">
            <div class="flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-bold font-manrope">Clinical Insights</h2>
                    <p class="text-on-surface-variant">Real-time analytics for {{ now()->format('F Y') }}</p>
                </div>
                <button class="bg-primary text-white rounded-xl px-6 py-3 font-bold flex items-center gap-2 shadow-sm">
                    <span class="material-symbols-outlined">file_download</span> Export Data
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <div class="md:col-span-4 bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="font-manrope text-xl font-bold mb-6">Common Illnesses</h3>
                    <div class="relative flex justify-center py-6">
                        <div class="w-48 h-48 rounded-full border-[18px] border-slate-50 flex items-center justify-center">
                            <div class="text-center">
                                <span class="block text-3xl font-bold">{{ $stats['seasonal_rate'] }}%</span>
                                <span class="text-[10px] uppercase font-bold tracking-widest">Seasonal</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-12 bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="font-manrope text-xl font-bold mb-8">Medication Inventory Tracking</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        @foreach($inventory as $item)
                        <div class="space-y-3">
                            <div class="flex justify-between items-end">
                                <span class="text-sm font-bold">{{ $item->name }}</span>
                                <span class="text-xs text-slate-500">{{ $item->stock }}/{{ $item->capacity }} units</span>
                            </div>
                            <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full {{ $item->status_color }} rounded-full" style="width: {{ ($item->stock / $item->capacity) * 100 }}%"></div>
                            </div>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">{{ $item->status_label }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>