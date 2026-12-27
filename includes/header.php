<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gestion de Pépinière des Plantes & Météo Agricole">
    <link rel="stylesheet" href="./css/output.css">
    <link rel="icon" href="./assets/icons/icon-argi.jpg" type="image/jpeg">
    <title>FloraDesk | Gestion de Plantes</title>
</head>

<body class="min-h-screen bg-[#f6f8f5] font-['DM_Sans'] text-slate-800">
    <!-- Application -->
    <div class="min-h-screen">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-20 hidden w-64 flex-col border-r border-slate-200/80 bg-white lg:flex">

            <!-- Logo -->
            <div class="flex h-20 items-center gap-3 border-b border-slate-100 px-6">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white">
                    <img src="./assets/icons/icon-argi.jpg" class="rounded-full" alt="logo website">
                </div>

                <div>
                    <h1 class="font-['Manrope'] text-xl font-extrabold tracking-tight text-slate-900">
                        Flora<span class="text-emerald-700">Desk</span>
                    </h1>
                    <p class="text-[11px] font-medium tracking-wide text-slate-400">
                        NURSERY MANAGEMENT
                    </p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 space-y-7 px-4 py-7" aria-label="Main navigation">

                <div>
                    <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">
                        Workspace
                    </p>

                    <div class="space-y-1">
                        <a href="#dashboard"
                            class="flex items-center gap-3 rounded-xl bg-emerald-50 px-3 py-3 text-sm font-semibold text-emerald-800">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                <rect x="14" y="14" width="7" height="7" rx="1.5" />
                            </svg>
                            Dashboard
                        </a>

                        <a href="#inventory"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-900">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z" />
                                <path d="M4 7.5 12 12l8-4.5M12 12v9" />
                            </svg>
                            Plant inventory
                        </a>

                        <a href="#weather"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-900">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M7 18a4 4 0 1 1 0-8 5.5 5.5 0 0 1 10.7 1.5A3.5 3.5 0 1 1 18 18z" />
                                <path d="M12 2v2M4.9 4.9l1.4 1.4M19.1 4.9l-1.4 1.4" />
                            </svg>
                            Weather
                        </a>
                    </div>
                </div>

                <div>
                    <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">
                        Management
                    </p>

                    <div class="space-y-1">
                        <a href="#inventory"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-900">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M12 3v18M3 12h18" />
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                            Stock monitoring
                        </a>

                        <a href="#add-plant"
                            class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-500 transition hover:bg-slate-50 hover:text-slate-900">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M12 5v14M5 12h14" />
                                <rect x="3" y="3" width="18" height="18" rx="4" />
                            </svg>
                            Add a plant
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Sidebar bottom -->
            <div class="m-4 rounded-2xl bg-emerald-50 p-4">
                <div class="mb-2 flex items-center gap-2">
                    <svg class="h-5 w-5 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <path d="M12 3v18M5 12h14" />
                        <path d="M12 3c-5 3-7 7-7 9a7 7 0 0 0 14 0c0-2-2-6-7-9z" />
                    </svg>
                    <p class="text-sm font-bold text-emerald-900">Grow sustainably</p>
                </div>
                <p class="text-xs leading-5 text-emerald-800/75">
                    Keep your nursery organized and your plants thriving.
                </p>
            </div>

            <!-- User profile -->
            <div class="flex items-center gap-3 border-t border-slate-100 px-5 py-4">
                <div
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 text-sm font-bold text-slate-600">
                    IM
                </div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-800">Ismail Mrakna</p>
                    <p class="text-xs text-slate-400">Administrator</p>
                </div>
            </div>
        </aside>
        <!-- Main content -->
        <main id="dashboard" class="lg:ml-64">

            <!-- Topbar -->
            <header class="sticky top-0 z-10 border-b border-slate-200/70 bg-white/90 backdrop-blur-xl">
                <div class="flex min-h-20 items-center justify-between gap-4 px-5 sm:px-8">

                    <div class="flex items-center gap-3">
                        <!-- Mobile logo -->
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-700 text-white lg:hidden">
                            <img class="rounded-full" src="./assets/icons/icon-argi.jpg" alt="logo of web site">
                        </div>

                        <div>
                            <p class="text-xs font-medium text-slate-400">Monday, November 30, 2026</p>
                            <h2 class="font-['Manrope'] text-lg font-bold text-slate-900 sm:text-xl">
                                Overview
                            </h2>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div
                            class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 sm:flex">
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m16 16 4 4" />
                            </svg>
                            <span class="text-xs text-slate-400">Search...</span>
                            <span
                                class="rounded border border-slate-200 bg-white px-1.5 py-0.5 text-[10px] text-slate-400">⌘
                                K</span>
                        </div>

                        <button type="button" aria-label="Notifications"
                            class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:bg-slate-50">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                                <path d="M10 21h4" />
                            </svg>
                            <span
                                class="absolute right-2 top-2 h-2 w-2 rounded-full border-2 border-white bg-rose-500"></span>
                        </button>

                        <div
                            class="hidden h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-800 sm:flex">
                            IM
                        </div>
                    </div>
                </div>
            </header>
            <!-- Dashboard content -->
            <div class="mx-auto max-w-[1600px] space-y-8 px-5 py-8 sm:px-8">

                <!-- Welcome -->
                <section class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="mb-2 text-sm font-medium text-emerald-700">
                            Your nursery at a glance
                        </p>
                        <h1 class="font-['Manrope'] text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                            Good morning, Ismail <span aria-hidden="true">🌿</span>
                        </h1>
                        <p class="mt-2 text-sm text-slate-500">
                            Here's what's happening in your nursery today.
                        </p>
                    </div>
                <?php
                // Affichage du message flash
                if (!empty($_SESSION['message'])) {
                $type = $_SESSION['message_type'] ?? 'success';
                echo '<div class="alert alert-' . htmlspecialchars($type) . '">';
                echo htmlspecialchars($_SESSION['message']);
                echo '</div>';
                unset($_SESSION['message'], $_SESSION['message_type']);
                }
                ?>

                    <a href="#add-plant"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 px-5 py-3 text-sm font-semibold text-white shadow-sm shadow-emerald-900/10 transition hover:bg-emerald-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Add new plant
                    </a>
                </section>