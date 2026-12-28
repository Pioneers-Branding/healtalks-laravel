<?php

namespace Database\Seeders;

use App\Models\Availability;
use App\Support\Catalog;
use Illuminate\Database\Seeder;

/** For testing: 10 am to 1 pm and 2 pm to 9 pm, all week, for every therapist without hours. */
class SampleHoursSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Catalog::slugs() as $slug) {
            if (Availability::where('therapist_slug', $slug)->exists()) {
                continue;
            }
            for ($d = 0; $d < 7; $d++) {
                foreach ([['10:00', '13:00'], ['14:00', '21:00']] as [$s, $e]) {
                    Availability::create(['therapist_slug' => $slug, 'weekday' => $d, 'start_time' => $s, 'end_time' => $e]);
                }
            }
        }
    }
}
