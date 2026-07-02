<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - TechStore Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#030712] text-slate-100 antialiased">
    <div class="relative min-h-full overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(34,211,238,0.12),_transparent_28%),radial-gradient(circle_at_top_right,_rgba(244,114,182,0.10),_transparent_22%),linear-gradient(180deg,_#030712_0%,_#0b1220_100%)]"></div>

        <div class="relative grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
            <section class="hidden p-8 lg:flex lg:flex-col lg:justify-center lg:p-10">
                <div class="tech-hero flex h-full flex-col justify-between rounded-[2.5rem] p-10">
                    <div class="relative z-10 mx-auto flex w-full max-w-xl flex-col gap-10">
                        <div class="flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/15 text-white shadow-lg shadow-cyan-500/20 backdrop-blur-md border border-white/10">
                                <i class="fas fa-bolt text-xl"></i>
                            </div>
                            <div>
                                <span class="text-2xl font-bold tracking-tight text-white">TechStore</span>
                                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-white/70">Admin Panel</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="tech-chip">Premium SaaS Commerce</div>
                            <h1 class="max-w-lg text-5xl font-bold leading-tight tracking-tight text-white">
                                Manage your store with confidence and clarity.
                            </h1>
                            <p class="max-w-xl text-lg leading-8 text-white/80">
                                A clean, modern workspace for inventory, orders, customers, and analytics. Built to feel fast, trustworthy, and easy to use on any screen.
                            </p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-md">
                                <i class="fas fa-chart-line text-lg text-cyan-300"></i>
                                <p class="mt-3 text-sm font-semibold text-white">Live insights</p>
                                <p class="mt-1 text-sm text-white/70">Track what matters at a glance.</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-md">
                                <i class="fas fa-box text-lg text-sky-300"></i>
                                <p class="mt-3 text-sm font-semibold text-white">Inventory flow</p>
                                <p class="mt-1 text-sm text-white/70">Keep products organized and ready.</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/10 p-4 backdrop-blur-md">
                                <i class="fas fa-lock text-lg text-violet-300"></i>
                                <p class="mt-3 text-sm font-semibold text-white">Secure access</p>
                                <p class="mt-1 text-sm text-white/70">Protected admin control for your team.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="flex items-center justify-center px-6 py-10 sm:px-8 lg:px-12">
                <div class="w-full max-w-md">
                    <div class="mb-8 text-center lg:hidden">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-violet-600 text-white shadow-lg shadow-cyan-500/20 border border-white/10">
                            <i class="fas fa-bolt text-xl"></i>
                        </div>
                        <h1 class="text-2xl font-bold tracking-tight text-white">TechStore</h1>
                        <p class="mt-1 text-sm font-semibold uppercase tracking-[0.24em] text-slate-400">Admin Panel</p>
                    </div>

                    <div class="tech-panel px-6 py-8 sm:px-8 lg:px-10">
                        @yield('content')
                    </div>

                    <p class="mt-6 text-center text-sm text-slate-500">
                        @yield('footer_text')
                    </p>
                </div>
            </section>
        </div>
    </div>

    @yield('scripts')
</body>
</html>