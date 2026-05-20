<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $reports = Report::query()
            ->with('reviewer')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->when($request->filled('severity'), function ($query) use ($request) {
                $query->where('severity', $request->string('severity'));
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q');

                $query->where(function ($nested) use ($keyword) {
                    $nested
                        ->where('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('location_text', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:20', 'max:2000'],
            'incident_type' => ['required', 'in:harassment,stalking,unsafe_transport,discrimination,cyber_abuse,other'],
            'location_text' => ['required', 'string', 'max:160'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'occurred_at' => ['required', 'date', 'before_or_equal:now'],
            'severity' => ['required', 'in:low,medium,high,critical'],
            'anonymous' => ['nullable', 'boolean'],
            'contact_email' => ['nullable', 'email', 'max:160'],
        ]);

        $isAnonymous = $request->boolean('anonymous');

        if (! $isAnonymous && empty($validated['contact_email'])) {
            return back()
                ->withErrors(['contact_email' => 'Please add a contact email so moderators can follow up.'])
                ->withInput();
        }

        $report = Report::create([
            ...$validated,
            'anonymous' => $isAnonymous,
            'contact_email' => $isAnonymous ? null : $validated['contact_email'],
            'status' => 'submitted',
            'upvotes' => 0,
        ]);

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Your report has been submitted. Safety coordinators have been notified.');
    }

    public function show(Report $report)
    {
        $report->load('reviewer');

        $relatedReports = Report::query()
            ->where('id', '!=', $report->id)
            ->where('location_text', $report->location_text)
            ->latest()
            ->take(3)
            ->get();

        return view('reports.show', compact('report', 'relatedReports'));
    }

    public function moderate(Request $request, Report $report)
    {
        /** @var User $user */
        $user = $request->user();

        if (! $user->hasAnyRole([User::ROLE_SAFETY_OFFICER, User::ROLE_ADMIN])) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:submitted,in_review,escalated,resolved'],
            'moderator_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $report->update([
            'status' => $validated['status'],
            'moderator_note' => $validated['moderator_note'] ?? null,
            'reviewed_by' => $user->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Moderation update saved successfully.');
    }
}
