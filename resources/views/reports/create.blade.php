<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-teal-300">New Safety Report</p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Report an incident confidentially</h2>
        </div>
    </x-slot>

    <div class="relative overflow-hidden bg-stone-950">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(20,184,166,0.1),_transparent_25%),radial-gradient(circle_at_bottom_right,_rgba(249,115,22,0.08),_transparent_30%)]"></div>

        <div class="relative mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="rounded-[2rem] border border-rose-400/20 bg-rose-500/10 p-5 text-sm text-rose-100 shadow-xl shadow-black/20">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-xl shadow-black/20 sm:p-8">
                <form method="POST" action="{{ route('reports.store') }}" class="grid gap-5 md:grid-cols-2">
                    @csrf

                    <label class="grid gap-2 text-sm font-medium text-white/70">
                        Incident title
                        <input type="text" name="title" value="{{ old('title') }}" required maxlength="120" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70">
                        Incident type
                        <select name="incident_type" required class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white focus:border-teal-400 focus:outline-none">
                            <option value="">Select one</option>
                            <option value="harassment" @selected(old('incident_type') === 'harassment')>Harassment</option>
                            <option value="stalking" @selected(old('incident_type') === 'stalking')>Stalking</option>
                            <option value="unsafe_transport" @selected(old('incident_type') === 'unsafe_transport')>Unsafe transport</option>
                            <option value="discrimination" @selected(old('incident_type') === 'discrimination')>Discrimination</option>
                            <option value="cyber_abuse" @selected(old('incident_type') === 'cyber_abuse')>Cyber abuse</option>
                            <option value="other" @selected(old('incident_type') === 'other')>Other</option>
                        </select>
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70">
                        Where did it happen?
                        <input type="text" name="location_text" value="{{ old('location_text') }}" placeholder="Building, corridor, bus stop, hostel area" required maxlength="160" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70">
                        Date and time of incident
                        <input type="datetime-local" name="occurred_at" value="{{ old('occurred_at') }}" required class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white focus:border-teal-400 focus:outline-none">
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70">
                        Latitude (optional)
                        <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude') }}" placeholder="28.6118000" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70">
                        Longitude (optional)
                        <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude') }}" placeholder="77.2294000" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70">
                        Severity level
                        <select name="severity" required class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white focus:border-teal-400 focus:outline-none">
                            @foreach (['low', 'medium', 'high', 'critical'] as $level)
                                <option value="{{ $level }}" @selected(old('severity', 'medium') === $level)>{{ ucfirst($level) }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70 md:col-span-2">
                        Detailed description
                        <textarea name="description" rows="6" required minlength="20" maxlength="2000" placeholder="Explain what happened, approximate time, and whether support is urgently needed." class="rounded-[1.5rem] border border-white/10 bg-stone-950/80 px-4 py-3 text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">{{ old('description') }}</textarea>
                    </label>

                    <label class="flex items-center gap-3 rounded-2xl border border-white/10 bg-stone-950/60 px-4 py-4 text-sm font-medium text-white/75 md:col-span-2">
                        <input type="checkbox" name="anonymous" value="1" @checked(old('anonymous', '1') === '1') class="h-4 w-4 rounded border-white/20 bg-stone-900 text-teal-500 focus:ring-teal-400">
                        Keep this report anonymous
                    </label>

                    <label class="grid gap-2 text-sm font-medium text-white/70 md:col-span-2">
                        Contact email (required when not anonymous)
                        <input type="email" name="contact_email" value="{{ old('contact_email') }}" placeholder="name@example.com" class="rounded-2xl border border-white/10 bg-stone-950/80 px-4 py-3 text-white placeholder:text-white/35 focus:border-teal-400 focus:outline-none">
                    </label>

                    <div class="md:col-span-2 flex flex-wrap gap-3">
                        <button class="rounded-full bg-teal-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-teal-400" type="submit">Submit report</button>
                        <a href="{{ route('reports.index') }}" class="rounded-full border border-white/10 px-6 py-3 text-sm font-semibold text-white/80 transition hover:border-white/20 hover:text-white">Back to board</a>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
