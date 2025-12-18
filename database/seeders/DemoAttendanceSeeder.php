<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;

class DemoAttendanceSeeder extends Seeder
{
    public function run()
    {
        // Allow mass assignment for created_at/updated_at
        Attendance::unguard();

        $users = User::all();
        $statuses = ['present', 'late', 'absent'];

        // Generate attendance data for the last 6 months
        for ($month = 0; $month < 6; $month++) {
            $targetMonth = Carbon::now()->subMonths($month);
            $daysInMonth = $targetMonth->daysInMonth;

            foreach ($users as $user) {
                // Generate 20-25 working days per month
                $workingDays = rand(20, 25);

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    // Skip weekends (Saturday=6, Sunday=0)
                    $currentDate = Carbon::create($targetMonth->year, $targetMonth->month, $day);
                    if ($currentDate->isWeekend()) {
                        continue;
                    }

                    // Only create attendance for working days, and limit to workingDays
                    if ($day <= $workingDays) {
                        $status = $this->getRandomStatus($day);


                        // Only create if attendance doesn't exist for this date
                        $existing = Attendance::where('user_id', $user->id)
                            ->where('date', $currentDate->format('Y-m-d'))
                            ->first();


                        if (!$existing) {

                            Attendance::create([
                                'user_id' => $user->id,
                                'date' => $currentDate->format('Y-m-d'),
                                'check_in' => $this->getCheckInTime($status, $currentDate),
                                'check_out' => $this->getCheckOutTime($currentDate, $status),
                                'working_hours' => $this->getWorkingHours($status),
                                'status' => $status,
                                'notes' => $this->getRandomNotes($status),
                                'created_at' => $currentDate,
                                'updated_at' => $currentDate,
                            ]);
                        }
                    }
                }
            }
        }

        // Re-enable mass assignment protection
        Attendance::reguard();

        $this->command->info('Demo attendance data seeded successfully!');
    }

    private function getRandomStatus($day)
    {
        $rand = rand(1, 100);

        // More likely to be present, less likely to be absent
        if ($rand <= 85) {
            return 'present';
        } elseif ($rand <= 95) {
            return 'late';
        } else {
            return 'absent';
        }
    }



    private function getCheckInTime($status, $currentDate)
    {
        if ($status === 'absent') {
            return null;
        }

        if ($status === 'late') {
            return $currentDate->copy()->setTime(rand(9, 10), rand(0, 59));
        } elseif ($status === 'present') {
            return $currentDate->copy()->setTime(rand(7, 9), rand(0, 59));
        }
        return null;
    }

    private function getCheckOutTime($currentDate, $status)
    {
        if ($status === 'absent') {
            return null;
        }

        return $currentDate->copy()->setTime(rand(17, 18), rand(0, 59));
    }

    private function getWorkingHours($status)
    {
        if ($status === 'absent') {
            return 0;
        } elseif ($status === 'late') {
            return rand(70, 85) / 10; // 7.0 - 8.5 hours
        } else {
            return rand(75, 90) / 10; // 7.5 - 9.0 hours
        }
    }

    private function getRandomNotes($status)
    {
        $notes = [
            'present' => ['Normal working day', 'Regular attendance', 'Standard work hours'],
            'late' => ['Traffic jam', 'Public transport delay', 'Personal matter'],
            'absent' => ['Sick leave', 'Personal emergency', 'Family matter']
        ];

        $statusNotes = $notes[$status] ?? ['No notes'];
        return $statusNotes[array_rand($statusNotes)];
    }
}

