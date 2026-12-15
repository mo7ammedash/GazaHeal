<?php

namespace Database\Seeders;

use App\Models\AvailabilitySlot;
use App\Models\ProviderProfile;
use App\Models\RecoveryProfile;
use App\Models\SpecialistProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class UsersAndProfilesSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'full_name' => 'طارق المنصور',
            'phone_number' => '+970599000001',
            'email' => 'admin@gazaheal.org',
            'password_hash' => 'Password123!',
            'role' => 'admin',
            'account_status' => 'active',
        ]);

        $specialistUser = User::create([
            'full_name' => 'د. سلمى الخطيب',
            'phone_number' => '+970599000002',
            'email' => 'salma.specialist@gazaheal.org',
            'password_hash' => 'Password123!',
            'role' => 'specialist',
            'account_status' => 'active',
        ]);

        $specialist = SpecialistProfile::create([
            'user_id' => $specialistUser->user_id,
            'specialty_type' => 'psychological',
            'license_number' => 'PSY-2026-410',
            'credentials_doc_url' => 'https://example.org/docs/salma-license.pdf',
            'bio' => 'أخصائية دعم نفسي واجتماعي بخبرة في التعامل مع ضغوط الأزمات والتعافي المجتمعي.',
            'verification_status' => 'verified',
            'verified_by' => $admin->user_id,
        ]);

        $providerUser = User::create([
            'full_name' => 'مؤسسة أمل للتنمية',
            'phone_number' => '+970599000003',
            'email' => 'hr@amal-dev.org',
            'password_hash' => 'Password123!',
            'role' => 'provider',
            'account_status' => 'active',
        ]);

        ProviderProfile::create([
            'user_id' => $providerUser->user_id,
            'entity_name' => 'مؤسسة أمل للتنمية والتمكين',
            'entity_type' => 'local_initiative',
            'registration_doc_url' => 'https://example.org/docs/amal-reg.pdf',
            'verification_status' => 'verified',
            'verified_by' => $admin->user_id,
        ]);

        $citizenUser = User::create([
            'full_name' => 'يوسف أبو عودة',
            'phone_number' => '+970599000004',
            'email' => 'yousef.citizen@example.org',
            'password_hash' => 'Password123!',
            'role' => 'citizen',
            'account_status' => 'active',
        ]);

        RecoveryProfile::create([
            'user_id' => $citizenUser->user_id,
            'priority_tracks' => ['psych', 'career'],
            'needs_description' => 'بحاجة إلى جلسات دعم نفسي منتظمة وفرصة تدريب أو عمل عن بُعد في تطوير الويب.',
            'skills_qualifications' => ['Laravel', 'Vue.js', 'SQL', 'Problem Solving'],
            'location_area' => 'غزة - الرمال',
            'data_sharing_consent' => true,
        ]);

        $firstDate = now()->addDays(2);
        AvailabilitySlot::create([
            'specialist_id' => $specialist->specialist_id,
            'day_of_week' => $firstDate->format('l'),
            'slot_date' => $firstDate->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '10:45:00',
            'session_mode' => 'phone',
            'is_booked' => true,
        ]);

        $secondDate = now()->addDays(3);
        AvailabilitySlot::create([
            'specialist_id' => $specialist->specialist_id,
            'day_of_week' => $secondDate->format('l'),
            'slot_date' => $secondDate->toDateString(),
            'start_time' => '12:00:00',
            'end_time' => '12:45:00',
            'session_mode' => 'online',
            'is_booked' => false,
        ]);
    }
}