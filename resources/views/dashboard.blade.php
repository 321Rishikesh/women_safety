@php
    $statusLabels = [
        'submitted' => 'Submitted',
        'in_review' => 'In Review',
        'escalated' => 'Escalated',
        'resolved' => 'Resolved',
    ];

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

    $incidentLabels = [
        'harassment' => 'Harassment',
        'stalking' => 'Stalking',
        'unsafe_transport' => 'Unsafe Transport',
        'discrimination' => 'Discrimination',
        'cyber_abuse' => 'Cyber Abuse',
        'other' => 'Other',
    ];

    $dashboardReports = $recentReports->map(function ($report) use ($statusLabels, $incidentLabels) {
        return [
            'id' => $report->id,
            'title' => $report->title,
            'severity' => $report->severity,
            'status' => $report->status,
            'status_label' => $statusLabels[$report->status] ?? str($report->status)->headline()->value(),
            'incident_type' => $incidentLabels[$report->incident_type] ?? str($report->incident_type)->headline()->value(),
            'location' => $report->location_text,
            'occurred_at' => optional($report->occurred_at)->format('d M Y, h:i A'),
            'summary' => str($report->description)->limit(145)->value(),
            'anonymous' => $report->anonymous,
            'reviewer' => optional($report->reviewer)->name,
        ];
    })->values();

    $safetyTips = [
        'Share verified route or transport details for late returns from labs, libraries, or events.',
        'Escalate repeated low-level incidents early before they normalize into unsafe campus patterns.',
        'Use community hotspot data to improve guard placement, lighting, and monitored pickup points.',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-300">SafeCampus Community Watch</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Women Safety Monitoring Dashboard</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('reports.index') }}" class="inline-flex items-center rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-white/80 transition hover:border-white/25 hover:text-white">
                    Open reports
                </a>
                <a href="{{ route('reports.create') }}" class="inline-flex items-center rounded-full bg-teal-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-400">
                    Submit report
                </a>
            </div>
        </div>
    </x-slot>

    <div
        x-data="{
            reports: @js($dashboardReports),
            tips: @js($safetyTips),
            filter: 'all',
            query: '',
            activeTab: 'overview',
            tipIndex: 0,
            nextTip() { this.tipIndex = (this.tipIndex + 1) % this.tips.length; },
            get filteredReports() {
                return this.reports.filter((report) => {
                    const matchesFilter = this.filter === 'all' || report.severity === this.filter || report.status === this.filter;
                    const needle = this.query.trim().toLowerCase();
                    const haystack = `${report.title} ${report.location} ${report.incident_type} ${report.status_label}`.toLowerCase();
                    return matchesFilter && (needle === '' || haystack.includes(needle));
                });
            }
        }"
        x-init="setInterval(() => nextTip(), 4500)"
        class="relative overflow-hidden bg-stone-950"
    >
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(20,184,166,0.12),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(249,115,22,0.12),_transparent_30%)]"></div>

        <div class="relative mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
            <section class="grid gap-6 xl:grid-cols-[1.35fr_0.95fr]">
                <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-black/30 backdrop-blur sm:p-8">
                    <div class="flex flex-col gap-6 xl:flex-row xl:items-start xl:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-300">Community-first response</p>
                            <h1 class="mt-4 text-3xl font-semibold tracking-tight text-white sm:text-4xl">Monitor campus safety signals, respond faster, and build trust through visible action.</h1>
                            <p class="mt-4 text-base leading-7 text-white/70 sm:text-lg">
                                This workspace helps students, officers, and school administrators manage women’s safety reports with clearer trends, stronger follow-up, and responsive decision-making.
                            </p>
                        </div>

                        <div class="grid min-w-[220px] gap-3">
                            <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                <p class="text-sm text-white/55">Critical open cases</p>
                                <p class="mt-2 text-3xl font-semibold text-rose-200">{{ $criticalReports }}</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-black/20 p-4">
                                <p class="text-sm text-white/55">Resolution rate</p>
                                <p class="mt-2 text-3xl font-semibold text-emerald-200">{{ $resolutionRate }}%</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-5">
                            <p class="text-sm text-white/55">Total reports</p>
                            <p class="mt-3 text-3xl font-semibold text-white">{{ $totalReports }}</p>
                        </article>
                        <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-5">
                            <p class="text-sm text-white/55">Active follow-ups</p>
                            <p class="mt-3 text-3xl font-semibold text-sky-200">{{ $activeReports }}</p>
                        </article>
                        <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-5">
                            <p class="text-sm text-white/55">Resolved cases</p>
                            <p class="mt-3 text-3xl font-semibold text-emerald-200">{{ $resolvedReports }}</p>
                        </article>
                        <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-5">
                            <p class="text-sm text-white/55">Tracked hotspots</p>
                            <p class="mt-3 text-3xl font-semibold text-orange-200">{{ $hotspotCount }}</p>
                        </article>
                    </div>

                    <div class="mt-6 rounded-2xl border border-teal-400/15 bg-gradient-to-r from-teal-500/10 to-orange-400/10 p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-teal-200">Rotating safety note</p>
                                <p class="mt-2 text-base leading-7 text-white/80" x-text="tips[tipIndex]"></p>
                            </div>
                            <button @click="nextTip()" class="inline-flex items-center justify-center rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-white/80 transition hover:border-white/20 hover:text-white">
                                Next tip
                            </button>
                        </div>
                    </div>
                </div>

                <div class="rounded-[2rem] border border-teal-400/20 bg-gradient-to-br from-teal-950 via-slate-950 to-orange-950 p-6 shadow-2xl shadow-black/30 sm:p-8">
                    <div class="flex items-center gap-2">
                        <button @click="activeTab = 'overview'" :class="activeTab === 'overview' ? 'bg-white text-stone-950' : 'bg-white/10 text-white/70'" class="rounded-full px-4 py-2 text-sm font-semibold transition">
                            Overview
                        </button>
                        <button @click="activeTab = 'health'" :class="activeTab === 'health' ? 'bg-white text-stone-950' : 'bg-white/10 text-white/70'" class="rounded-full px-4 py-2 text-sm font-semibold transition">
                            Health
                        </button>
                    </div>

                    <div x-show="activeTab === 'overview'" class="mt-6 space-y-4">
                        @foreach ($statusLabels as $status => $label)
                            @php
                                $count = $statusBreakdown[$status] ?? 0;
                                $percentage = $totalReports > 0 ? (int) round(($count / $totalReports) * 100) : 0;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between text-sm text-white/80">
                                    <span>{{ $label }}</span>
                                    <span>{{ $count }}</span>
                                </div>
                                <div class="mt-2 h-2 rounded-full bg-white/10">
                                    <div class="h-2 rounded-full bg-gradient-to-r from-teal-300 to-orange-300" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-8 rounded-2xl border border-white/10 bg-black/20 p-5">
                            <p class="text-sm text-white/55">Top incident types</p>
                            <div class="mt-4 space-y-3">
                                @forelse ($incidentBreakdown as $type => $count)
                                    <div class="flex items-center justify-between gap-4 text-sm">
                                        <span class="text-white/80">{{ $incidentLabels[$type] ?? str($type)->headline()->value() }}</span>
                                        <span class="rounded-full bg-white/10 px-3 py-1 font-semibold text-white">{{ $count }}</span>
                                    </div>
                                @empty
                                    <p class="text-sm text-white/60">No incident data available yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'health'" class="mt-6 grid gap-4 sm:grid-cols-2">
                        <article class="rounded-2xl border border-white/10 bg-black/20 p-5">
                            <p class="text-sm text-white/55">Anonymous sharing</p>
                            <p class="mt-2 text-3xl font-semibold text-white">{{ $anonymousShare }}%</p>
                            <p class="mt-3 text-sm leading-6 text-white/65">Shows whether students feel safe enough to report with identity protection.</p>
                        </article>
                        <article class="rounded-2xl border border-white/10 bg-black/20 p-5">
                            <p class="text-sm text-white/55">Review coverage</p>
                            <p class="mt-2 text-3xl font-semibold text-white">{{ $reviewCoverage }}%</p>
                            <p class="mt-3 text-sm leading-6 text-white/65">Tracks how much of the case intake has received moderator attention.</p>
                        </article>
                        <article class="rounded-2xl border border-white/10 bg-black/20 p-5 sm:col-span-2">
                            <p class="text-sm text-white/55">Intervention focus</p>
                            <p class="mt-3 text-sm leading-7 text-white/70">Use this view to compare participation confidence, moderation responsiveness, and repeated-location pressure before safety meetings.</p>
                        </article>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach (['low', 'medium', 'high', 'critical'] as $severity)
                    <article class="rounded-2xl border border-white/10 bg-white/5 p-5 shadow-lg shadow-black/20">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-white/60">{{ ucfirst($severity) }} severity</p>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $severityClasses[$severity] ?? '' }}">
                                {{ $severityBreakdown[$severity] ?? 0 }}
                            </span>
                        </div>
                        <p class="mt-4 text-sm leading-6 text-white/70">
                            {{ match ($severity) {
                                'low' => 'Minor concerns to monitor before they escalate.',
                                'medium' => 'Cases needing active review and follow-up.',
                                'high' => 'Urgent safety concerns needing rapid action.',
                                'critical' => 'Highest priority risks requiring immediate intervention.',
                            } }}
                        </p>
                    </article>
                @endforeach
            </section>

            <section class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                <div class="space-y-6">
                    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-300">Reactive monitoring board</p>
                                <h3 class="mt-2 text-2xl font-semibold text-white">Live case scan</h3>
                            </div>

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <input
                                    x-model="query"
                                    type="text"
                                    placeholder="Search title, location, incident, or status"
                                    class="w-full rounded-full border border-white/10 bg-stone-950/80 px-4 py-3 text-sm text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none sm:w-72"
                                >
                                <div class="flex flex-wrap gap-2">
                                    <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-teal-500 text-white' : 'bg-white/5 text-white/70'" class="rounded-full px-4 py-2 text-sm font-medium transition">All</button>
                                    <button @click="filter = 'critical'" :class="filter === 'critical' ? 'bg-rose-500 text-white' : 'bg-white/5 text-white/70'" class="rounded-full px-4 py-2 text-sm font-medium transition">Critical</button>
                                    <button @click="filter = 'submitted'" :class="filter === 'submitted' ? 'bg-sky-500 text-white' : 'bg-white/5 text-white/70'" class="rounded-full px-4 py-2 text-sm font-medium transition">Submitted</button>
                                    <button @click="filter = 'resolved'" :class="filter === 'resolved' ? 'bg-emerald-500 text-white' : 'bg-white/5 text-white/70'" class="rounded-full px-4 py-2 text-sm font-medium transition">Resolved</button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-4 lg:grid-cols-2">
                            <template x-for="report in filteredReports" :key="report.id">
                                <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-5 transition hover:-translate-y-0.5 hover:border-white/20">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="inline-flex rounded-full px-3 py-1 text-xs font-semibold capitalize"
                                            :class="{
                                                'bg-emerald-500/15 text-emerald-200 ring-1 ring-inset ring-emerald-400/20': report.severity === 'low',
                                                'bg-amber-500/15 text-amber-200 ring-1 ring-inset ring-amber-400/20': report.severity === 'medium',
                                                'bg-orange-500/15 text-orange-200 ring-1 ring-inset ring-orange-400/20': report.severity === 'high',
                                                'bg-rose-500/15 text-rose-200 ring-1 ring-inset ring-rose-400/20': report.severity === 'critical'
                                            }"
                                            x-text="report.severity"
                                        ></span>
                                        <span
                                            class="inline-flex rounded-full px-3 py-1 text-xs font-semibold"
                                            :class="{
                                                'bg-sky-500/15 text-sky-200 ring-1 ring-inset ring-sky-400/20': report.status === 'submitted',
                                                'bg-violet-500/15 text-violet-200 ring-1 ring-inset ring-violet-400/20': report.status === 'in_review',
                                                'bg-orange-500/15 text-orange-200 ring-1 ring-inset ring-orange-400/20': report.status === 'escalated',
                                                'bg-emerald-500/15 text-emerald-200 ring-1 ring-inset ring-emerald-400/20': report.status === 'resolved'
                                            }"
                                            x-text="report.status_label"
                                        ></span>
                                    </div>

                                    <div class="mt-4 flex items-start justify-between gap-4">
                                        <h4 class="text-lg font-semibold text-white" x-text="report.title"></h4>
                                        <a :href="`/reports/${report.id}`" class="shrink-0 rounded-full border border-white/10 px-3 py-1 text-xs font-semibold text-white/75 transition hover:border-white/20 hover:text-white">
                                            View
                                        </a>
                                    </div>
                                    <p class="mt-2 text-sm leading-6 text-white/65" x-text="report.summary"></p>

                                    <div class="mt-4 grid gap-2 text-sm text-white/55">
                                        <div class="flex items-center justify-between gap-4">
                                            <span x-text="report.location"></span>
                                            <span x-text="report.occurred_at"></span>
                                        </div>
                                        <div class="flex items-center justify-between gap-4">
                                            <span x-text="report.incident_type"></span>
                                            <span x-text="report.anonymous ? 'Anonymous report' : 'Named report'"></span>
                                        </div>
                                    </div>
                                </article>
                            </template>

                            <div x-show="filteredReports.length === 0" class="rounded-2xl border border-dashed border-white/15 bg-stone-950/60 p-8 text-center text-white/65 lg:col-span-2">
                                No reports match the current filter. Try another severity, status, or search term.
                            </div>
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-300">Case intake trend</p>
                                <h3 class="mt-2 text-2xl font-semibold text-white">Last 7 days</h3>
                            </div>
                            <span class="rounded-full border border-white/10 px-4 py-2 text-sm text-white/65">Peak daily count: {{ $peakDailyReports }}</span>
                        </div>

                        <div class="mt-6 grid grid-cols-7 gap-3">
                            @foreach ($weeklyTrend as $day)
                                @php
                                    $height = $peakDailyReports > 0 ? max(12, (int) round(($day['total'] / $peakDailyReports) * 140)) : 12;
                                @endphp
                                <div class="flex flex-col items-center gap-3">
                                    <div class="flex h-40 w-full items-end justify-center rounded-2xl border border-white/10 bg-stone-950/80 p-3">
                                        <div class="w-full rounded-xl bg-gradient-to-t from-teal-400 to-orange-300" style="height: {{ $height }}px"></div>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-sm font-semibold text-white">{{ $day['total'] }}</p>
                                        <p class="text-xs uppercase tracking-[0.2em] text-white/40">{{ $day['label'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="space-y-6">
                    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-orange-300">Urgent attention</p>
                                <h3 class="mt-2 text-2xl font-semibold text-white">Priority alerts</h3>
                            </div>
                            <span class="rounded-full bg-rose-500/15 px-3 py-1 text-xs font-semibold text-rose-200 ring-1 ring-inset ring-rose-400/20">
                                {{ $priorityAlerts->count() }} open
                            </span>
                        </div>

                        <div class="mt-6 space-y-4">
                            @forelse ($priorityAlerts as $alert)
                                <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $severityClasses[$alert->severity] ?? '' }}">
                                            {{ ucfirst($alert->severity) }}
                                        </span>
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$alert->status] ?? '' }}">
                                            {{ $statusLabels[$alert->status] ?? str($alert->status)->headline()->value() }}
                                        </span>
                                    </div>
                                    <div class="mt-3 flex items-start justify-between gap-4">
                                        <div>
                                            <h4 class="text-base font-semibold text-white">{{ $alert->title }}</h4>
                                            <p class="mt-2 text-sm leading-6 text-white/60">{{ $alert->location_text }}</p>
                                        </div>
                                        <a href="{{ route('reports.show', $alert) }}" class="rounded-full border border-white/10 px-3 py-1 text-xs font-semibold text-white/75 transition hover:border-white/20 hover:text-white">
                                            Review
                                        </a>
                                    </div>
                                    <p class="mt-2 text-xs uppercase tracking-[0.2em] text-white/40">{{ optional($alert->occurred_at)->diffForHumans() }}</p>
                                </article>
                            @empty
                                <p class="text-sm text-white/60">No urgent alerts right now.</p>
                            @endforelse
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-300">Quick actions</p>
                        <div class="mt-5 grid gap-3">
                            <a href="{{ route('reports.create') }}" class="rounded-2xl border border-white/10 bg-stone-950/80 p-4 transition hover:border-white/20">
                                <p class="font-semibold text-white">Submit a new incident</p>
                                <p class="mt-2 text-sm leading-6 text-white/60">Create a new community report with location, severity, and follow-up details.</p>
                            </a>
                            <a href="{{ route('reports.index') }}" class="rounded-2xl border border-white/10 bg-stone-950/80 p-4 transition hover:border-white/20">
                                <p class="font-semibold text-white">Review all reports</p>
                                <p class="mt-2 text-sm leading-6 text-white/60">Browse incidents, filter by severity, and inspect case history.</p>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="rounded-2xl border border-white/10 bg-stone-950/80 p-4 transition hover:border-white/20">
                                <p class="font-semibold text-white">Update coordinator profile</p>
                                <p class="mt-2 text-sm leading-6 text-white/60">Keep your account details and contact information up to date.</p>
                            </a>
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-300">Emergency support</p>
                        <div class="mt-5 space-y-3 text-sm text-white/70">
                            <div class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                                <p class="font-semibold text-white">Campus safety office</p>
                                <p class="mt-2">24x7 response desk for urgent campus support and intervention escalation.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                                <p class="font-semibold text-white">Student support cell</p>
                                <p class="mt-2">For counseling, documentation support, and confidential follow-up after incidents.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                                <p class="font-semibold text-white">Transport and hostel watch</p>
                                <p class="mt-2">Use hotspot data to guide safer late-hour routes, pickup zones, and guard deployment.</p>
                            </div>
                        </div>
                    </section>
                </div>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-teal-300">Campus hotspot watch</p>
                        <h3 class="mt-2 text-2xl font-semibold text-white">Frequent reporting locations</h3>
                    </div>
                    <span class="rounded-full border border-white/10 px-4 py-2 text-sm text-white/70">{{ $hotspots->count() }} locations mapped</span>
                </div>

                <div class="mt-6 overflow-hidden rounded-2xl border border-white/10">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-white/10 text-left text-sm text-white/75">
                            <thead class="bg-white/5 text-xs uppercase tracking-[0.22em] text-white/45">
                                <tr>
                                    <th class="px-4 py-4 font-medium">Location</th>
                                    <th class="px-4 py-4 font-medium">Reports</th>
                                    <th class="px-4 py-4 font-medium">Critical</th>
                                    <th class="px-4 py-4 font-medium">Latitude</th>
                                    <th class="px-4 py-4 font-medium">Longitude</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10 bg-stone-950/80">
                                @forelse ($hotspots as $spot)
                                    <tr>
                                        <td class="px-4 py-4 font-medium text-white">{{ $spot->location_text }}</td>
                                        <td class="px-4 py-4">{{ $spot->total_reports }}</td>
                                        <td class="px-4 py-4">{{ $spot->critical_reports }}</td>
                                        <td class="px-4 py-4">{{ $spot->latitude }}</td>
                                        <td class="px-4 py-4">{{ $spot->longitude }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-white/55">No hotspot coordinates available yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
