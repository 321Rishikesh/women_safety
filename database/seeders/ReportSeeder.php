<?php

namespace Database\Seeders;

use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reports = [
            [
                'title' => 'Repeated verbal harassment near science block',
                'description' => 'Students reported repeated harassment in the evening near the science block corridor. The issue has happened for a week and security presence is low after 6:30 PM.',
                'incident_type' => 'harassment',
                'location_text' => 'Science Block, East Corridor',
                'latitude' => 28.6114500,
                'longitude' => 77.2292500,
                'occurred_at' => now()->subDays(2)->subHours(3),
                'severity' => 'high',
                'anonymous' => true,
                'contact_email' => null,
                'status' => 'in_review',
                'reviewed_by' => 2,
                'reviewed_at' => now()->subDay(),
                'moderator_note' => 'Night patrol increased from 6:30 PM to 9:00 PM.',
                'upvotes' => 18,
            ],
            [
                'title' => 'Dark pathway behind hostel gate',
                'description' => 'The pathway behind the hostel gate remains unlit at night. Multiple students feel unsafe while returning from library sessions and requested urgent lighting support.',
                'incident_type' => 'unsafe_transport',
                'location_text' => 'Hostel Road Back Gate',
                'latitude' => 28.6122000,
                'longitude' => 77.2281000,
                'occurred_at' => now()->subDays(5)->subHours(2),
                'severity' => 'critical',
                'anonymous' => false,
                'contact_email' => 'safety.volunteer@campus.org',
                'status' => 'escalated',
                'reviewed_by' => 3,
                'reviewed_at' => now()->subDays(4),
                'moderator_note' => 'Escalated to facilities for urgent streetlight and CCTV installation.',
                'upvotes' => 34,
            ],
            [
                'title' => 'Inappropriate messages in class group',
                'description' => 'Several students received inappropriate direct and group chat messages from unknown IDs linked to class channels. Screenshots were shared with mentors.',
                'incident_type' => 'cyber_abuse',
                'location_text' => 'Department WhatsApp Groups',
                'latitude' => 28.6109500,
                'longitude' => 77.2310000,
                'occurred_at' => now()->subDay()->subHours(5),
                'severity' => 'medium',
                'anonymous' => true,
                'contact_email' => null,
                'status' => 'submitted',
                'upvotes' => 12,
            ],
            [
                'title' => 'Unsafe auto-rickshaw pickup point',
                'description' => 'The current auto-rickshaw pickup point has no guard visibility and students reported drivers making unsafe comments. Requesting monitored pickup zone and camera.',
                'incident_type' => 'unsafe_transport',
                'location_text' => 'Main Gate Pickup Bay',
                'latitude' => 28.6130500,
                'longitude' => 77.2299800,
                'occurred_at' => now()->subDays(8),
                'severity' => 'high',
                'anonymous' => false,
                'contact_email' => 'community.rep@campus.org',
                'status' => 'resolved',
                'reviewed_by' => 2,
                'reviewed_at' => now()->subDays(6),
                'moderator_note' => 'Pickup lane shifted to monitored zone and guard desk assigned.',
                'upvotes' => 41,
            ],
            [
                'title' => 'Discriminatory remarks during lab session',
                'description' => 'A group of students reported repeated discriminatory remarks during practical labs. Mentorship team has been informed and statement collection is in progress.',
                'incident_type' => 'discrimination',
                'location_text' => 'Electronics Lab 2',
                'latitude' => 28.6118000,
                'longitude' => 77.2305500,
                'occurred_at' => now()->subDays(3)->subHours(4),
                'severity' => 'high',
                'anonymous' => true,
                'contact_email' => null,
                'status' => 'in_review',
                'reviewed_by' => 2,
                'reviewed_at' => now()->subDays(2),
                'moderator_note' => 'Department committee initiated conflict resolution and policy reminder.',
                'upvotes' => 27,
            ],
        ];

        foreach ($reports as $report) {
            Report::create($report);
        }
    }
}
