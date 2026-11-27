<?php

namespace Database\Seeders;

use App\Models\ExpenseClaim;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\Payslip;
use App\Models\User;
use Illuminate\Database\Seeder;

class WorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $employees = User::where('role', 'employee')->get();

        foreach ($employees as $employee) {
            LeaveBalance::create([
                'user_id' => $employee->id,
                'year' => now()->year,
                'annual' => 14,
                'used' => random_int(0, 8),
            ]);

            for ($i = 0; $i < random_int(2, 5); $i++) {
                $start = now()->subDays(random_int(20, 240))->startOfDay();
                $days = random_int(1, 5);

                LeaveRequest::create([
                    'user_id' => $employee->id,
                    'type' => fake()->randomElement(LeaveRequest::TYPES),
                    'start_date' => $start,
                    'end_date' => $start->copy()->addDays($days - 1),
                    'days' => $days,
                    'reason' => fake()->sentence(12),
                    'status' => fake()->randomElement(['approved', 'approved', 'rejected', 'pending']),
                    'decided_by' => $employee->manager_id,
                    'decided_at' => $start->copy()->addDay(),
                    'manager_comment' => fake()->optional(0.4)->sentence(8),
                ]);
            }

            for ($i = 0; $i < random_int(2, 4); $i++) {
                ExpenseClaim::create([
                    'user_id' => $employee->id,
                    'title' => fake()->randomElement(['Client visit — KL', 'Team lunch', 'Parking and toll', 'Office supplies', 'Conference travel']),
                    'category' => fake()->randomElement(ExpenseClaim::CATEGORIES),
                    'amount' => fake()->randomFloat(2, 25, 850),
                    'expense_date' => now()->subDays(random_int(10, 180)),
                    'description' => fake()->sentence(10),
                    'status' => fake()->randomElement(['approved', 'approved', 'pending', 'rejected', 'draft']),
                    'decided_by' => $employee->manager_id,
                    'decided_at' => now()->subDays(random_int(1, 90)),
                    'manager_comment' => fake()->optional(0.4)->sentence(8),
                ]);
            }

            for ($month = 1; $month <= 3; $month++) {
                $period = now()->subMonths($month)->format('Y-m');
                $gross = fake()->randomFloat(2, 3200, 12000);
                $deductions = round($gross * 0.17, 2);

                Payslip::create([
                    'user_id' => $employee->id,
                    'period' => $period,
                    'gross' => $gross,
                    'deductions' => $deductions,
                    'net' => round($gross - $deductions, 2),
                    'issued_at' => now()->subMonths($month)->startOfMonth(),
                ]);
            }
        }
    }
}
