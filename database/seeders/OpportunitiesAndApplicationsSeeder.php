<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Opportunity;
use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class OpportunitiesAndApplicationsSeeder extends Seeder
{
    public function run(): void
    {
        $provider = ProviderProfile::first();
        $citizen = User::where('role', 'citizen')->first();

        if (! $provider || ! $citizen) {
            return;
        }

        $opportunity = Opportunity::create([
            'provider_id' => $provider->provider_id,
            'title' => 'مطور ويب عن بُعد (Laravel & Vue)',
            'category' => 'remote_job',
            'description' => 'فرصة عمل عن بُعد لبناء وصيانة تطبيقات ويب خدمية وتنموية.',
            'required_skills' => ['Laravel', 'Vue.js', 'SQL'],
            'deadline' => now()->addWeeks(3)->toDateString(),
            'status' => 'open',
        ]);

        Opportunity::create([
            'provider_id' => $provider->provider_id,
            'title' => 'منحة تدريبية في إدارة المشاريع الرقمية',
            'category' => 'training',
            'description' => 'برنامج تدريبي عملي مع إرشاد مهني مباشر للمتقدمين.',
            'required_skills' => ['Communication', 'Agile', 'Documentation'],
            'deadline' => now()->addMonth()->toDateString(),
            'status' => 'open',
        ]);

        Application::create([
            'opportunity_id' => $opportunity->opportunity_id,
            'citizen_id' => $citizen->user_id,
            'match_score' => 92.50,
            'cover_note' => 'لدي خبرة عملية في Laravel وVue وبناء واجهات API متكاملة.',
            'status' => 'pending',
        ]);
    }
}