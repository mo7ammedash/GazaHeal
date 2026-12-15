<?php

namespace Database\Seeders;

use App\Models\AvailabilitySlot;
use App\Models\CounselingSession;
use App\Models\RecoveryPlanNote;
use App\Models\RecoveryProfile;
use App\Models\SpecialistProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class SessionsAndRecoverySeeder extends Seeder
{
    public function run(): void
    {
        $citizen = User::where('role', 'citizen')->first();
        $specialist = SpecialistProfile::first();
        $profile = RecoveryProfile::first();
        $bookedSlot = AvailabilitySlot::where('is_booked', true)->first();

        if (! $citizen || ! $specialist || ! $profile || ! $bookedSlot) {
            return;
        }

        $session = CounselingSession::create([
            'citizen_id' => $citizen->user_id,
            'specialist_id' => $specialist->specialist_id,
            'slot_id' => $bookedSlot->slot_id,
            'session_type' => 'individual',
            'status' => 'scheduled',
            'meeting_link' => 'https://meet.gazaheal.org/session-001',
        ]);

        RecoveryPlanNote::create([
            'profile_id' => $profile->profile_id,
            'specialist_id' => $specialist->specialist_id,
            'session_id' => $session->session_id,
            'action_goals' => 'تطبيق تمارين تهدئة يومية وتحديد هدفين مهنيين أسبوعيين للتأهل للعمل عن بُعد.',
            'clinical_notes' => 'ملاحظة سرية للأخصائي: المستفيد متعاون ولديه دافعية واضحة رغم ضغوط المرحلة.',
            'progress_status' => 'in_progress',
        ]);
    }
}