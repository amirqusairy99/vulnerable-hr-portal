<?php

namespace Database\Seeders;

use App\Models\Holiday;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(['key' => 'company_name'], ['value' => 'Northwind Holdings Sdn Bhd']);
        Setting::updateOrCreate(['key' => 'webhook_url'], ['value' => '']);
        Setting::updateOrCreate(['key' => 'holiday_source_url'], ['value' => '']);

        $year = now()->year;
        $holidays = [
            "{$year}-01-01" => 'New Year’s Day',
            "{$year}-02-10" => 'Chinese New Year',
            "{$year}-02-11" => 'Chinese New Year Holiday',
            "{$year}-05-01" => 'Labour Day',
            "{$year}-06-03" => 'Agong’s Birthday',
            "{$year}-08-31" => 'National Day',
            "{$year}-09-16" => 'Malaysia Day',
            "{$year}-11-03" => 'Deepavali',
            "{$year}-12-25" => 'Christmas Day',
        ];

        foreach ($holidays as $date => $name) {
            Holiday::updateOrCreate(['date' => $date], ['name' => $name, 'source' => 'seed']);
        }
    }
}
