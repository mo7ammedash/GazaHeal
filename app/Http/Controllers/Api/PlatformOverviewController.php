<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CounselingSession;
use App\Models\Opportunity;
use App\Models\RecoveryProfile;
use App\Models\ResourceDirectory;
use App\Models\SpecialistProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlatformOverviewController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $track = $request->query('track');

        $resourcesQuery = ResourceDirectory::query()
            ->where('is_approved', true)
            ->select([
                'resource_id',
                'title',
                'track_category',
                'content_type',
                'contact_info',
                'content_body',
            ]);

        if (in_array($track, ['psych', 'career', 'living_shelter'], true)) {
            $resourcesQuery->where('track_category', $track);
        }

        $verifiedSpecialists = SpecialistProfile::query()
            ->where('verification_status', 'verified')
            ->with(['user:user_id,full_name'])
            ->get([
                'specialist_id',
                'user_id',
                'specialty_type',
                'bio',
                'verification_status',
            ]);

        $stats = [
            'active_recovery_profiles' => RecoveryProfile::count(),
            'verified_specialists' => SpecialistProfile::where('verification_status', 'verified')->count(),
            'open_opportunities' => Opportunity::where('status', 'open')->count(),
            'completed_sessions' => CounselingSession::where('status', 'completed')->count(),
        ];

        return response()->json([
            'status' => 'ok',
            'stats' => $stats,
            'tracks' => [
                [
                    'key' => 'psych',
                    'title' => 'الدعم النفسي والاجتماعي',
                    'description' => 'جلسات إرشادية فردية وجماعية بسرية تامة مع أخصائيين معتمدين.',
                ],
                [
                    'key' => 'career',
                    'title' => 'بوابة التمكين والعمل والتدريب',
                    'description' => 'فرص عمل عن بُعد، منح تدريبية، ومطابقة ذكية حسب المهارات.',
                ],
                [
                    'key' => 'living_shelter',
                    'title' => 'المبادرات المحلية والمعيشية',
                    'description' => 'دليل موثق وخفيف البيانات للمبادرات والخدمات المحلية في غزة.',
                ],
            ],
            'verified_specialists' => $verifiedSpecialists,
            'approved_resources' => $resourcesQuery->get(),
        ]);
    }
}