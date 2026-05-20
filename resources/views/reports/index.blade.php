@php
    $severityClasses = [
        'low' => 'bg-emerald-500/15 text-emerald-200 ring-1 ring-inset ring-emerald-400/20',
        'medium' => 'bg-amber-500/15 text-amber-200 ring-1 ring-inset ring-amber-400/20',
        'high' => 'bg-orange-500/15 text-orange-200 ring-1 ring-inset ring-orange-400/20',
        'critical' => 'bg-rose-500/15 text-rose-200 ring-1 ring-inset ring-rose-400/20',
    ];

    $statusClasses = [
        'submitted' => 'bg-sky-500/15 text-sky-200 ring-1 ring-inset ring-sky-400/20',
        'in_review' => 'bg-violet-500/15 text-violet-200 ring-1 ring-inset ring-violet-400/20',
        'escalated' => 'bg-orange-500/15 text-orange-200 ring-1 ring-inset ring-orange-400/20',
        'resolved' => 'bg-emerald-500/15 text-emerald-200 ring-1 ring-inset ring-emerald-400/20',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-300">Community Reports</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Monitoring Board</h2>
            </div>
            <a href="{{ route('reports.create') }}" class="inline-flex items-center rounded-full bg-teal-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-400">
                Submit New Report
            </a>
        </div>
    </x-slot>

    <div class="relative overflow-hidden bg-stone-950">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(20,184,166,0.1),_transparent_25%),radial-gradient(circle_at_bottom_right,_rgba(249,115,22,0.08),_transparent_30%)]"></div>

        <div class="relative mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                <form method="GET" action="{{ route('reports.index') }}" class="grid gap-4 lg:grid-cols-[2fr_1fr_1fr_auto]">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search title, location, or details" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-sm text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">

                    <select name="status" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-sm text-white focus:border-teal-400 focus:outline-none">
                        <option value="">All statuses</option>
                        @foreach (['submitted', 'in_review', 'escalated', 'resolved'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                        @endforeach
                    </select>

                    <select name="severity" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-sm text-white focus:border-teal-400 focus:outline-none">
                        <option value="">All severity</option>
                        @foreach (['low', 'medium', 'high', 'critical'] as $level)
                            <option value="{{ $level }}" @selected(request('severity') === $level)>{{ ucfirst($level) }}</option>
                        @endforeach
                    </select>

                    <button class="rounded-2xl bg-teal-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-400" type="submit">
                        Apply
                    </button>
                </form>
            </section>

            @if ($reports->isEmpty())
                <section class="rounded-[2rem] border border-dashed border-white/15 bg-white/5 p-10 text-center shadow-xl shadow-black/20">
                    <h3 class="text-xl font-semibold text-white">No reports found</h3>
                    <p class="mt-3 text-white/60">Try different filters or submit a new report for this area.</p>
                </section>
            @else
                <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($reports as $report)
                        <article class="rounded-[2rem] border border-white/10 bg-white/5 p-5 shadow-xl shadow-black/20 transition hover:-translate-y-0.5 hover:border-white/20">
                            <div class="flex flex-wrap gap-2">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $severityClasses[$report->severity] ?? '' }}">
                                    {{ ucfirst($report->severity) }}
                                </span>
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$report->status] ?? '' }}">
                                    {{ str_replace('_', ' ', ucfirst($report->status)) }}
                                </span>
                            </div>

                            <h3 class="mt-4 text-lg font-semibold text-white">{{ $report->title }}</h3>
                            <p class="mt-3 text-sm leading-6 text-white/65">{{ \Illuminate\Support\Str::limit($report->description, 150) }}</p>

                            <div class="mt-4 grid gap-2 text-sm text-white/55">
                                <div class="flex items-center justify-between gap-4">
                                    <span>{{ $report->location_text }}</span>
                                    <span>{{ $report->occurred_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-4">
                                    <span>{{ str_replace('_', ' ', ucfirst($report->incident_type)) }}</span>
                                    <span>{{ $report->anonymous ? 'Anonymous' : 'Named' }}</span>
                                </div>
                            </div>

                            <a class="mt-5 inline-flex items-center rounded-full border border-white/10 px-4 py-2 text-sm font-semibold text-white/80 transition hover:border-white/20 hover:text-white" href="{{ route('reports.show', $report) }}">
                                Open case details
                            </a>
                        </article>
                    @endforeach
                </section>

                <div class="rounded-[2rem] border border-white/10 bg-white/5 p-4 shadow-xl shadow-black/20">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
