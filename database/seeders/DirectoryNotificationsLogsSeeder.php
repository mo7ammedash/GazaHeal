<?php

namespace Database\Seeders;

use App\Models\AuditModerationLog;
use App\Models\Notification;
use App\Models\ProviderProfile;
use App\Models\ResourceDirectory;
use App\Models\User;
use Illuminate\Database\Seeder;

class DirectoryNotificationsLogsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $citizen = User::where('role', 'citizen')->first();
        $provider = ProviderProfile::first();

        if (! $admin || ! $citizen) {
            return;
        }

        ResourceDirectory::create([
            'author_id' => $admin->user_id,
            'title' => 'دليل سريع لإدارة التوتر والتنفس الموجّه',
            'track_category' => 'psych',
            'content_type' => 'guide',
            'contact_info' => 'الدعم النفسي - خط المساندة 1800',
            'content_body' => 'تمارين عملية قصيرة تساعد على خفض حدة التوتر اليومي واستعادة التركيز.',
            'is_approved' => true,
        ]);

        ResourceDirectory::create([
            'author_id' => $admin->user_id,
            'title' => 'أساسيات إعداد السيرة الذاتية للعمل الحر عن بُعد',
            'track_category' => 'career',
            'content_type' => 'article',
            'contact_info' => 'career@gazaheal.org',
            'content_body' => 'خطوات واضحة لإبراز المشاريع والمهارات العملية للمستقلين.',
            'is_approved' => true,
        ]);

        Notification::create([
            'user_id' => $citizen->user_id,
            'title' => 'تأكيد موعد الجلسة الإرشادية',
            'message_body' => 'تم حجز جلستك بنجاح، يرجى تفقد تفاصيل الموعد داخل المنصة.',
            'channel' => 'in_app',
            'is_read' => false,
        ]);

        if ($provider) {
            AuditModerationLog::create([
                'admin_id' => $admin->user_id,
                'target_entity_type' => 'provider_profile',
                'target_entity_id' => $provider->provider_id,
                'action_taken' => 'verify',
                'reason' => 'تم التحقق من وثائق التسجيل والاعتماد الرسمي للجهة.',
            ]);
        }
    }
}