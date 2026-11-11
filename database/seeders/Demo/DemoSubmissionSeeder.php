<?php

namespace Database\Seeders\Demo;

use App\Enums\ReportStatus;
use App\Enums\ReportType;
use App\Enums\SubmissionStatus;
use App\Enums\UserRole;
use App\Models\Report;
use App\Models\Submission;
use App\Models\User;
use App\Models\VendingMachine;
use Illuminate\Database\Seeder;

/**
 * A few submissions in every status (to try the moderation queue) and some user reports.
 * Photo paths point to files that do not exist: this is demo data only.
 */
class DemoSubmissionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', UserRole::User)->get();
        $moderator = User::where('role', UserRole::Moderator)->first();
        $machines = VendingMachine::with('machineDrinks.drink')->inRandomOrder()->take(8)->get();

        $statuses = [
            SubmissionStatus::Pending,
            SubmissionStatus::Pending,
            SubmissionStatus::Processing,
            SubmissionStatus::NeedsReview,
            SubmissionStatus::NeedsReview,
            SubmissionStatus::Approved,
            SubmissionStatus::Approved,
            SubmissionStatus::Rejected,
        ];

        foreach ($statuses as $i => $status) {
            $machine = $machines[$i];
            $slots = $machine->machineDrinks->take(4);
            $isProcessed = ! in_array($status, [SubmissionStatus::Pending, SubmissionStatus::Processing], true);

            $aiItems = $slots->values()->map(fn ($slot, $n) => [
                'raw_name' => $slot->drink->name_ja,
                'price_yen' => $slot->price_yen,
                'temperature' => $slot->temperature->value,
                'sold_out' => ! $slot->is_available,
                'confidence' => fake()->randomFloat(3, 0.55, 0.98),
                'bbox' => ['x' => 0.15 + 0.2 * $n, 'y' => 0.3, 'w' => 0.12, 'h' => 0.2],
            ]);

            $submission = Submission::factory()->create([
                'user_id' => $users->random()->id,
                'vending_machine_id' => $isProcessed ? $machine->id : null,
                'location' => $machine->location,
                'status' => $status,
                'recognizer' => $isProcessed ? 'demo' : null,
                'ai_result' => $isProcessed ? ['is_vending_machine' => $status !== SubmissionStatus::Rejected, 'items' => $aiItems] : null,
                'ai_confidence' => $isProcessed ? $aiItems->avg('confidence') : null,
                'final_result' => $status === SubmissionStatus::Approved ? ['items' => $aiItems] : null,
                'reviewed_by' => in_array($status, [SubmissionStatus::Approved, SubmissionStatus::Rejected], true) ? $moderator?->id : null,
                'reviewed_at' => in_array($status, [SubmissionStatus::Approved, SubmissionStatus::Rejected], true) ? now()->subDays(fake()->numberBetween(1, 10)) : null,
                'rejection_reason' => $status === SubmissionStatus::Rejected ? 'Photo is too blurry to read prices.' : null,
            ]);

            $photo = $submission->photos()->create([
                'disk' => 'local',
                'path' => "demo/submissions/{$submission->id}.jpg",
                'width' => 3024,
                'height' => 4032,
                'taken_at' => $submission->created_at,
                'training_consent' => true,
            ]);

            if (! $isProcessed) {
                continue;
            }

            foreach ($slots->values() as $n => $slot) {
                $submission->items()->create([
                    'submission_photo_id' => $photo->id,
                    'drink_id' => $slot->drink_id,
                    'raw_name' => $aiItems[$n]['raw_name'],
                    'price_yen' => $aiItems[$n]['price_yen'],
                    'temperature' => $slot->temperature,
                    'is_sold_out' => $aiItems[$n]['sold_out'],
                    'confidence' => $aiItems[$n]['confidence'],
                    'bbox' => $aiItems[$n]['bbox'],
                    'is_confirmed' => $status === SubmissionStatus::Approved,
                ]);
            }
        }

        $this->seedReports($users, $moderator);
    }

    private function seedReports($users, ?User $moderator): void
    {
        $machine = VendingMachine::with('machineDrinks')->inRandomOrder()->first();

        Report::create([
            'user_id' => $users->random()->id,
            'vending_machine_id' => $machine->id,
            'machine_drink_id' => $machine->machineDrinks->first()?->id,
            'type' => ReportType::WrongPrice,
            'comment' => '実際は10円高かったです。',
            'status' => ReportStatus::Open,
        ]);

        Report::create([
            'user_id' => $users->random()->id,
            'vending_machine_id' => VendingMachine::inRandomOrder()->value('id'),
            'type' => ReportType::MachineMissing,
            'comment' => 'The machine was removed last week.',
            'status' => ReportStatus::Open,
        ]);

        Report::create([
            'user_id' => $users->random()->id,
            'vending_machine_id' => VendingMachine::inRandomOrder()->value('id'),
            'type' => ReportType::WrongLocation,
            'status' => ReportStatus::Resolved,
            'resolved_by' => $moderator?->id,
            'resolved_at' => now()->subDays(3),
        ]);
    }
}
