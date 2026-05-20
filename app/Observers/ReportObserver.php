<?php

namespace App\Observers;

use App\Models\Report;
use App\Models\User;
use App\Notifications\CriticalReportAlert;
use Illuminate\Support\Facades\Notification;

class ReportObserver
{
    public function created(Report $report): void
    {
        if ($report->severity === 'critical') {
            $this->notifyModerators($report, 'critical_severity');
        }

        if ($report->status === 'escalated') {
            $this->notifyModerators($report, 'escalated_status');
        }
    }

    public function updated(Report $report): void
    {
        if ($report->wasChanged('severity') && $report->severity === 'critical') {
            $this->notifyModerators($report, 'critical_severity');
        }

        if ($report->wasChanged('status') && $report->status === 'escalated') {
            $this->notifyModerators($report, 'escalated_status');
        }
    }

    private function notifyModerators(Report $report, string $trigger): void
    {
        $users = User::query()
            ->whereIn('role', [User::ROLE_SAFETY_OFFICER, User::ROLE_ADMIN])
            ->pluck('id');

        // Queue notifications instead of sending synchronously
        Notification::send(
            User::whereIn('id', $users)->get(),
            new CriticalReportAlert($report, $trigger)
        );
    }
}
