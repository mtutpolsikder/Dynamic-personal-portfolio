<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class DemoContentSeeder extends Seeder
{
    public function run()
    {
        Setting::setValue('hero_title', 'Utpol Sikder', 'en');
        Setting::setValue('hero_subtitle', 'Digital Marketing Expert, AI Specialist, Cybersecurity Enthusiast', 'en');
        Setting::setValue('hero_title', 'উৎপল শিকদার', 'bn');
        Setting::setValue('hero_subtitle', 'ডিজিটাল মার্কেটিং এক্সপার্ট, এআই স্পেশালিস্ট, সাইবারসিকিউরিটি উৎসাহী', 'bn');
        // ...more demo content
    }
}