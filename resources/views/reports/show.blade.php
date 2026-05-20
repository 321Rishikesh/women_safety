@php
    $steps = ['submitted', 'in_review', 'escalated', 'resolved'];
    $currentStep = array_search($report->status, $steps, true);
    $currentStep = $currentStep === false ? 0 : $currentStep;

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
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-300">Case Detail</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">{{ $report->title }}</h2>
            </div>
            <a href="{{ route('reports.index') }}" class="inline-flex items-center rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-white/80 transition hover:border-white/25 hover:text-white">
                Back to board
            </a>
        </div>
    </x-slot>

    <div class="relative overflow-hidden bg-stone-950">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(20,184,166,0.1),_transparent_25%),radial-gradient(circle_at_bottom_right,_rgba(249,115,22,0.08),_transparent_30%)]"></div>

        <div class="relative mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $severityClasses[$report->severity] ?? '' }}">{{ ucfirst($report->severity) }}</span>
                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$report->status] ?? '' }}">{{ str_replace('_', ' ', ucfirst($report->status)) }}</span>
                </div>

                <p class="mt-5 max-w-4xl text-base leading-7 text-white/75">{{ $report->description }}</p>

                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                    <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-white/40">Location</p>
                        <p class="mt-2 text-sm text-white">{{ $report->location_text }}</p>
                    </article>
                    <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-white/40">Incident type</p>
                        <p class="mt-2 text-sm text-white">{{ str_replace('_', ' ', ucfirst($report->incident_type)) }}</p>
                    </article>
                    <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-white/40">Occurred at</p>
                        <p class="mt-2 text-sm text-white">{{ $report->occurred_at->format('d M Y, h:i A') }}</p>
                    </article>
                    <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-white/40">Visibility</p>
                        <p class="mt-2 text-sm text-white">{{ $report->anonymous ? 'Anonymous report' : 'Shared with contact details' }}</p>
                    </article>
                    <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                        <p class="text-xs uppercase tracking-[0.2em] text-white/40">Latest moderation</p>
                        <p class="mt-2 text-sm text-white">
                            @if ($report->reviewer)
                                {{ $report->reviewer->name }}
                                @if ($report->reviewed_at)
                                    <span class="text-white/50">({{ $report->reviewed_at->diffForHumans() }})</span>
                                @endif
                            @else
                                Pending review
                            @endif
                        </p>
                    </article>
                </div>

                @if ($report->moderator_note)
                    <div class="mt-6 rounded-[1.5rem] border border-teal-400/15 bg-teal-500/10 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-teal-200">Moderator note</p>
                        <p class="mt-3 text-sm leading-7 text-white/80">{{ $report->moderator_note }}</p>
                    </div>
                @endif
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                <h3 class="text-xl font-semibold text-white">Case progress</h3>
                <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    @foreach ($steps as $index => $step)
                        <div class="rounded-2xl border {{ $index <= $currentStep ? 'border-teal-400/20 bg-teal-500/10' : 'border-white/10 bg-stone-950/80' }} p-4">
                            <div class="flex h-9 w-9 items-center justify-center rounded-full {{ $index <= $currentStep ? 'bg-teal-400 text-stone-950' : 'bg-white/10 text-white/65' }} text-sm font-bold">
                                {{ $index + 1 }}
                            </div>
                            <p class="mt-4 text-sm font-semibold text-white">{{ str_replace('_', ' ', ucfirst($step)) }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            @if (auth()->user()?->hasAnyRole([\App\Models\User::ROLE_SAFETY_OFFICER, \App\Models\User::ROLE_ADMIN]))
                <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-teal-300">Officer workflow</p>
                            <h3 class="mt-2 text-xl font-semibold text-white">Moderation update</h3>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('reports.moderate', $report) }}" class="mt-5 grid gap-5 md:grid-cols-2">
                        @csrf
                        @method('PATCH')

                        <label class="grid gap-2 text-sm font-medium text-white/70">
                            Update status
                            <select name="status" required class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white focus:border-teal-400 focus:outline-none">
                                @foreach (['submitted', 'in_review', 'escalated', 'resolved'] as $status)
                                    <option value="{{ $status }}" @selected($report->status === $status)>{{ str_replace('_', ' ', ucfirst($status)) }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="grid gap-2 text-sm font-medium text-white/70 md:col-span-2">
                            Moderator note
                            <textarea name="moderator_note" rows="4" maxlength="1000" placeholder="Add follow-up actions, decisions, or support notes." class="rounded-[1.5rem] border border-white/10 bg-stone-950/80 px-4 py-3 text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">{{ old('moderator_note', $report->moderator_note) }}</textarea>
                        </label>

                        <button class="w-fit rounded-full bg-teal-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-teal-400" type="submit">
                            Save moderation update
                        </button>
                    </form>
                </section>
            @endif

            <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-teal-300">Nearby signals</p>
                        <h3 class="mt-2 text-xl font-semibold text-white">Related reports</h3>
                    </div>
                </div>

                @if ($relatedReports->isEmpty())
                    <p class="mt-5 text-sm text-white/60">No related reports found in the same location yet.</p>
                @else
                    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($relatedReports as $related)
                            <article class="rounded-2xl border border-white/10 bg-stone-950/80 p-4">
                                <h4 class="text-base font-semibold text-white">{{ $related->title }}</h4>
                                <p class="mt-2 text-sm leading-6 text-white/60">{{ $related->created_at->diffForHumans() }} in {{ $related->location_text }}</p>
                                <a href="{{ route('reports.show', $related) }}" class="mt-4 inline-flex rounded-full border border-white/10 px-4 py-2 text-sm font-semibold text-white/80 transition hover:border-white/20 hover:text-white">Open</a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
