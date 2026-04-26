<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Medication Log - Clinical Serenity</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&amp;family=Inter:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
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
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "fontFamily": {
                        "headline": ["Manrope"],
                        "body": ["Inter"],
                        "label": ["Inter"]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .font-manrope {
            font-family: 'Manrope', sans-serif;
        }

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
    <aside
        class="h-screen w-72 fixed left-0 top-0 hidden md:flex flex-col bg-slate-50 dark:bg-slate-950 tonal-layering bg-slate-100/50 dark:bg-slate-900/50 py-8 gap-1 font-inter text-sm font-medium tracking-wide">
        <div class="px-8 mb-8">
            <h1 class="font-manrope font-bold text-blue-800 dark:text-blue-200 text-xl">Clinic Central</h1>
            <p class="text-xs text-slate-500">Health Provider Portal</p>
        </div>
        <nav class="flex-grow space-y-1">
            <a class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>
                Dashboard
            </a>
            <a class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="personal_injury">personal_injury</span>
                Patient Records
            </a>
            <a class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="calendar_month">calendar_month</span>
                Appointments
            </a>
            <a class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="medical_information">medical_information</span>
                Consultations
            </a>
            <a class="flex items-center bg-blue-50 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-xl mx-4 py-3 px-4 shadow-sm font-bold scale-98 active:scale-95 transition-transform duration-200"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="medication"
                    style="font-variation-settings: 'FILL' 1;">medication</span>
                Pharmacy
            </a>
            <a class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-3 px-4 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-white dark:hover:bg-slate-800 rounded-xl transition-all scale-98 active:scale-95 duration-200"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="analytics">analytics</span>
                Reports
            </a>
        </nav>
        <div class="mt-auto pt-6 space-y-1">
            <button
                class="mx-8 mb-6 py-3 px-6 bg-primary text-on-primary rounded-xl font-bold shadow-lg hover:shadow-primary/20 transition-all active:scale-95 bg-gradient-to-br from-primary to-primary-container">
                New Record
            </button>
            <a class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-2 px-4 hover:text-blue-600 transition-all"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="settings">settings</span>
                Settings
            </a>
            <a class="flex items-center text-slate-500 dark:text-slate-400 mx-4 py-2 px-4 hover:text-blue-600 transition-all"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="help">help</span>
                Support
            </a>
        </div>
    </aside>
    <main class="md:ml-72 min-h-screen flex flex-col">
        <header
            class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl docked full-width top-0 sticky z-30 shadow-sm transition-all duration-300 ease-out">
            <div class="flex justify-between items-center w-full px-8 py-4 max-w-[1920px] mx-auto">
                <div class="flex items-center gap-6">
                    <span class="text-xl font-bold font-manrope text-blue-700 dark:text-blue-300">Clinical
                        Serenity</span>
                    <div
                        class="hidden lg:flex items-center bg-slate-100 dark:bg-slate-800 rounded-full px-4 py-1.5 gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-sm" data-icon="search">search</span>
                        <input class="bg-transparent border-none focus:ring-0 text-sm w-64 placeholder:text-slate-400"
                            placeholder="Search pharmacy logs..." type="text" />
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-blue-600 dark:text-blue-400 font-manrope font-semibold tracking-tight">Nurse
                        Portal</span>
                    <div class="flex gap-2">
                        <button
                            class="p-2 text-slate-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-all"><span
                                class="material-symbols-outlined"
                                data-icon="notifications">notifications</span></button>
                        <button
                            class="p-2 text-slate-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-all"><span
                                class="material-symbols-outlined" data-icon="dark_mode">dark_mode</span></button>
                    </div>
                    <div
                        class="w-10 h-10 rounded-full bg-surface-container-highest overflow-hidden border-2 border-white shadow-sm">
                        <img alt="User profile" class="w-full h-full object-cover"
                            data-alt="professional portrait of a female nurse in clinical scrubs with a kind and confident expression in a bright studio"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCjrVvOIgnnOEbdoh2pD8XnqZ0el7wox-ZGiHx7bRb2NDEbmBy9Igfjqhe494tF71Pac5WfAVJGRs-KMxXi14X1-s2jfn6MnMs1qK0BJ0sgag1uRWxM7q-pe3z4v2hGM6EUzRkEHlpw2G6IiYyUcbAnyGEiQ_0mCQyIXblhqjtdoLHz4tpOrm5ERPaAg3tZxxqi8hcOLlurBtec9sTsM0L6HIDXgdqDXPPyBAPi-CIF6jDo5gV6Ujrks17x5JHH6JjSsF94tPBdBz4" />
                    </div>
                </div>
            </div>
        </header>
        <section class="p-8 max-w-[1600px] w-full mx-auto space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold font-manrope text-on-surface tracking-tight">Medication Log</h2>
                    <p class="text-on-surface-variant mt-1">Daily administration history for student healthcare</p>
                </div>
                <button
                    class="flex items-center gap-2 px-6 py-3.5 bg-gradient-to-br from-primary to-primary-container text-on-primary rounded-xl font-bold shadow-lg shadow-primary/10 hover:shadow-primary/20 transition-all active:scale-95">
                    <span class="material-symbols-outlined" data-icon="add">add</span>
                    Log New Medication
                </button>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-surface-container-low rounded-3xl p-6 space-y-4">
                        <h3 class="font-manrope font-bold text-lg text-primary">Daily Overview</h3>
                        <div class="space-y-4">
                            <div class="bg-surface-container-lowest p-4 rounded-2xl shadow-sm">
                                <p
                                    class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold text-[10px]">
                                    Total Administered</p>
                                <p class="text-3xl font-bold font-manrope text-on-surface mt-1">42</p>
                            </div>
                            <div
                                class="bg-surface-container-lowest p-4 rounded-2xl shadow-sm border-l-4 border-tertiary">
                                <p
                                    class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold text-[10px]">
                                    Pending Scheduled</p>
                                <p class="text-3xl font-bold font-manrope text-on-surface mt-1">08</p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-white rounded-3xl p-6 shadow-sm border border-outline-variant/10 overflow-hidden relative">
                        <div class="relative z-10">
                            <h3 class="font-manrope font-bold text-lg text-on-surface">Pharmacy Stock</h3>
                            <p class="text-xs text-on-surface-variant mb-4">Urgent replenishment needed</p>
                            <ul class="space-y-3">
                                <li class="flex justify-between items-center text-sm">
                                    <span class="text-on-surface-variant">Paracetamol 500mg</span>
                                    <span
                                        class="px-2 py-1 bg-error-container text-on-error-container rounded-lg text-xs font-bold">12
                                        left</span>
                                </li>
                                <li class="flex justify-between items-center text-sm">
                                    <span class="text-on-surface-variant">Ibuprofen Syrup</span>
                                    <span
                                        class="px-2 py-1 bg-surface-container-high text-on-surface rounded-lg text-xs font-bold">4
                                        units</span>
                                </li>
                            </ul>
                        </div>
                        <div class="absolute bottom-0 right-0 opacity-5">
                            <span class="material-symbols-outlined text-9xl" data-icon="pill">pill</span>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-3">
                    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden shadow-sm">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-surface-container-low/50">
                                        <th
                                            class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">
                                            Student Name</th>
                                        <th
                                            class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">
                                            Medication</th>
                                        <th
                                            class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">
                                            Dose</th>
                                        <th
                                            class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">
                                            Time</th>
                                        <th
                                            class="px-6 py-5 font-manrope font-bold text-on-surface tracking-tight text-sm">
                                            Administered By</th>
                                        <th class="px-6 py-5"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs">
                                                    JA</div>
                                                <span class="font-semibold text-on-surface">Julian Anderson</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-primary text-sm"
                                                    data-icon="medication">medication</span>
                                                <span class="text-on-surface-variant text-sm">Albuterol Inhaler</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-sm text-on-surface-variant">2 Puffs</td>
                                        <td class="px-6 py-5">
                                            <span
                                                class="px-3 py-1 bg-surface-container text-primary font-manrope font-bold text-xs rounded-full">10:15
                                                AM</span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <span class="text-sm font-medium text-on-surface">Nurse Sarah Chen</span>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            <button
                                                class="p-2 opacity-0 group-hover:opacity-100 transition-opacity"><span
                                                    class="material-symbols-outlined text-outline"
                                                    data-icon="more_vert">more_vert</span></button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-xs">
                                                    MW</div>
                                                <span class="font-semibold text-on-surface">Maya Williams</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-primary text-sm"
                                                    data-icon="pill">pill</span>
                                                <span class="text-on-surface-variant text-sm">Ritalin 10mg</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-sm text-on-surface-variant">1 Tablet</td>
                                        <td class="px-6 py-5">
                                            <span
                                                class="px-3 py-1 bg-surface-container text-primary font-manrope font-bold text-xs rounded-full">09:00
                                                AM</span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <span class="text-sm font-medium text-on-surface">Nurse Sarah Chen</span>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            <button
                                                class="p-2 opacity-0 group-hover:opacity-100 transition-opacity"><span
                                                    class="material-symbols-outlined text-outline"
                                                    data-icon="more_vert">more_vert</span></button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-xs">
                                                    LT</div>
                                                <span class="font-semibold text-on-surface">Leo Thompson</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-primary text-sm"
                                                    data-icon="vaccines">vaccines</span>
                                                <span class="text-on-surface-variant text-sm">Insulin (Lispro)</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-sm text-on-surface-variant">4 Units</td>
                                        <td class="px-6 py-5">
                                            <span
                                                class="px-3 py-1 bg-surface-container text-primary font-manrope font-bold text-xs rounded-full">08:45
                                                AM</span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <span class="text-sm font-medium text-on-surface">Nurse Michael Roe</span>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            <button
                                                class="p-2 opacity-0 group-hover:opacity-100 transition-opacity"><span
                                                    class="material-symbols-outlined text-outline"
                                                    data-icon="more_vert">more_vert</span></button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-700 font-bold text-xs">
                                                    ER</div>
                                                <span class="font-semibold text-on-surface">Ethan Rivera</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-primary text-sm"
                                                    data-icon="healing">healing</span>
                                                <span class="text-on-surface-variant text-sm">Advil Liquid</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-sm text-on-surface-variant">5ml</td>
                                        <td class="px-6 py-5">
                                            <span
                                                class="px-3 py-1 bg-surface-container text-primary font-manrope font-bold text-xs rounded-full">08:15
                                                AM</span>
                                        </td>
                                        <td class="px-6 py-5">
                                            <span class="text-sm font-medium text-on-surface">Nurse Sarah Chen</span>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            <button
                                                class="p-2 opacity-0 group-hover:opacity-100 transition-opacity"><span
                                                    class="material-symbols-outlined text-outline"
                                                    data-icon="more_vert">more_vert</span></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-surface-container rounded-3xl p-6 flex items-center gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl"
                            data-icon="clinical_notes">clinical_notes</span>
                    </div>
                    <div>
                        <h4 class="font-manrope font-bold text-on-surface">Compliance Check</h4>
                        <p class="text-xs text-on-surface-variant mt-1">98% record accuracy this week</p>
                    </div>
                </div>
                <div class="bg-surface-container rounded-3xl p-6 flex items-center gap-6">
                    <div class="w-16 h-16 rounded-2xl bg-tertiary/10 flex items-center justify-center text-tertiary">
                        <span class="material-symbols-outlined text-3xl" data-icon="verified_user">verified_user</span>
                    </div>
                    <div>
                        <h4 class="font-manrope font-bold text-on-surface">Parental Consents</h4>
                        <p class="text-xs text-on-surface-variant mt-1">All active logs have valid consent</p>
                    </div>
                </div>
                <div class="bg-surface-container rounded-3xl p-6 flex items-center gap-6">
                    <div
                        class="w-16 h-16 rounded-2xl bg-error-container/20 flex items-center justify-center text-error">
                        <span class="material-symbols-outlined text-3xl" data-icon="warning">warning</span>
                    </div>
                    <div>
                        <h4 class="font-manrope font-bold text-on-surface">Critical Alerts</h4>
                        <p class="text-xs text-on-surface-variant mt-1">2 allergies noted in today's roster</p>
                    </div>
                </div>
            </div>
        </section>
        <footer
            class="w-full py-6 mt-auto bg-slate-50 dark:bg-slate-950 tonal-shift-top border-t border-slate-100 dark:border-slate-900 flex flex-col md:flex-row justify-between items-center px-12 gap-4">
            <p class="font-manrope font-bold text-slate-400 dark:text-slate-600 text-[10px] tracking-widest uppercase">©
                2024 Clinical Serenity Management. All Rights Reserved.</p>
            <div class="flex gap-8">
                <a class="font-inter text-[10px] font-bold tracking-widest uppercase text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100"
                    href="#">Emergency Protocol</a>
                <a class="font-inter text-[10px] font-bold tracking-widest uppercase text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100"
                    href="#">Privacy Policy</a>
                <a class="font-inter text-[10px] font-bold tracking-widest uppercase text-slate-400 dark:text-slate-500 hover:text-blue-500 transition-colors opacity-70 hover:opacity-100"
                    href="#">Compliance</a>
            </div>
        </footer>
    </main>
    <div class="fixed bottom-8 right-8 z-40 hidden">
        <button
            class="w-14 h-14 bg-primary text-on-primary rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all">
            <span class="material-symbols-outlined" data-icon="edit">edit</span>
        </button>
    </div>
</body>

</html>