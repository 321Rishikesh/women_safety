<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-950 text-white antialiased">
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(20,184,166,0.18),_transparent_28%),radial-gradient(circle_at_bottom_left,_rgba(251,146,60,0.16),_transparent_30%)]"></div>

            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-6 sm:px-8 lg:px-10">
                @if (Route::has('login'))
                    <header class="flex items-center justify-end gap-3">
                        @auth
                            <a
                                href="{{ url('/dashboard') }}"
                                class="rounded-full border border-white/15 px-5 py-2 text-sm font-medium text-white transition hover:border-orange-400 hover:text-orange-300"
                            >
                                Dashboard
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="rounded-full px-5 py-2 text-sm font-medium text-white/80 transition hover:text-white"
                            >
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="rounded-full border border-white/15 px-5 py-2 text-sm font-medium text-white transition hover:border-orange-400 hover:bg-white/5"
                                >
                                    Register
                                </a>
                            @endif
                        @endauth
                    </header>
                @endif

                <main class="flex flex-1 items-center py-10 sm:py-14">
                    <div class="grid w-full gap-8 lg:grid-cols-[1.05fr_0.95fr]">
                        <section class="rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-black/30 backdrop-blur sm:p-10 lg:p-12">
                            <p class="text-sm font-semibold uppercase tracking-[0.28em] text-teal-300">
                                SafeCampus Community Watch
                            </p>

                            <h1 class="mt-6 max-w-3xl text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                                A community-based reporting and monitoring tool for women’s safety in schools and colleges.
                            </h1>

                            <p class="mt-6 max-w-2xl text-base leading-7 text-white/70 sm:text-lg">
                                Help students, staff, and campus teams report concerns early, track incidents responsibly, and build a safer environment through faster response and shared awareness.
                            </p>

                            <div class="mt-8 grid gap-3 text-sm text-white/80 sm:grid-cols-3">
                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                    <p class="font-semibold text-white">Anonymous-friendly reporting</p>
                                    <p class="mt-2 text-white/60">Encourage people to speak up without fear.</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                    <p class="font-semibold text-white">Campus monitoring</p>
                                    <p class="mt-2 text-white/60">Follow patterns, hotspots, and response progress.</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                    <p class="font-semibold text-white">Community action</p>
                                    <p class="mt-2 text-white/60">Support safer routes, quicker alerts, and accountability.</p>
                                </div>
                            </div>

                            <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                                <a
                                    href="{{ Route::has('login') ? (auth()->check() ? url('/dashboard') : route('login')) : '#' }}"
                                    class="inline-flex items-center justify-center rounded-full bg-teal-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-teal-400"
                                >
                                    {{ auth()->check() ? 'Open monitoring dashboard' : 'Get started' }}
                                </a>

                                <a
                                    href="https://laravel.com/docs"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="inline-flex items-center justify-center rounded-full border border-white/15 px-6 py-3 text-sm font-semibold text-white/85 transition hover:border-white/30 hover:bg-white/5 hover:text-white"
                                >
                                    Learn how the platform works
                                </a>
                            </div>
                        </section>

                        <section class="relative overflow-hidden rounded-[2rem] border border-teal-400/20 bg-gradient-to-br from-teal-950 via-slate-950 to-orange-950 p-8 sm:p-10 lg:p-12">
                            <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-teal-400/20 blur-3xl"></div>
                            <div class="absolute -bottom-20 -left-10 h-56 w-56 rounded-full bg-orange-400/20 blur-3xl"></div>

                            <div class="relative">
                                <div class="inline-flex rounded-full border border-teal-300/30 bg-teal-400/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-teal-100">
                                    Campus Safety Workflow
                                </div>

                                <div class="mt-8 space-y-4">
                                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                                        <p class="text-sm text-white/55">Step 1</p>
                                        <p class="mt-2 text-2xl font-semibold text-white">Report an issue</p>
                                        <p class="mt-2 text-sm leading-6 text-white/65">Students or staff can submit unsafe incidents, harassment concerns, or suspicious activity.</p>
                                    </div>

                                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                                        <p class="text-sm text-white/55">Step 2</p>
                                        <p class="mt-2 text-2xl font-semibold text-white">Track and monitor</p>
                                        <p class="mt-2 text-sm leading-6 text-white/65">Authorized teams review updates, identify recurring hotspots, and prioritize urgent follow-up.</p>
                                    </div>

                                    <div class="rounded-2xl border border-white/10 bg-black/20 p-5">
                                        <p class="text-sm text-white/55">Step 3</p>
                                        <p class="mt-2 text-2xl font-semibold text-white">Strengthen prevention</p>
                                        <p class="mt-2 text-sm leading-6 text-white/65">Use trends and community feedback to improve campus safety measures and response planning.</p>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
