<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function apply(Request $request, string $opportunityId): JsonResponse
    {
        $user = $request->user();

        if (! $user && $request->filled('citizen_id')) {
            $user = User::where('user_id', $request->input('citizen_id'))
                ->where('role', 'citizen')
                ->first();
        }

        if (! $user) {
            $user = User::where('role', 'citizen')->first();
        }

        if (! $user || $user->role !== 'citizen') {
            return response()->json(['message' => 'التقديم متاح لحسابات المواطنين فقط.'], 403);
        }

        $opportunity = Opportunity::where('opportunity_id', $opportunityId)
            ->where('status', 'open')
            ->firstOrFail();

        $alreadyApplied = Application::where('opportunity_id', $opportunity->opportunity_id)
            ->where('citizen_id', $user->user_id)
            ->exists();

        if ($alreadyApplied) {
            return response()->json([
                'message' => 'لقد تقدمت مسبقاً على هذه الفرصة.',
            ], 409);
        }

        $validated = $request->validate([
            'cover_note' => ['nullable', 'string', 'max:1500'],
        ]);

        $citizenSkills = array_map(
            static fn ($s) => mb_strtolower(trim((string) $s)),
            $user->recoveryProfile?->skills_qualifications ?? []
        );
        $requiredSkills = array_map(
            static fn ($s) => mb_strtolower(trim((string) $s)),
            $opportunity->required_skills ?? []
        );

        $matchScore = null;
        if (! empty($requiredSkills)) {
            $matched = count(array_intersect($citizenSkills, $requiredSkills));
            $matchScore = round(($matched / count($requiredSkills)) * 100, 2);
        }

        $application = Application::create([
            'opportunity_id' => $opportunity->opportunity_id,
            'citizen_id' => $user->user_id,
            'match_score' => $matchScore,
            'cover_note' => $validated['cover_note'] ?? null,
            'status' => 'pending',
        ]);

        Notification::create([
            'user_id' => $user->user_id,
            'title' => 'تأكيد استلام طلب التقديم',
            'message_body' => 'تم استلام طلبك على فرصة: ' . mb_substr($opportunity->title, 0, 80),
            'channel' => 'in_app',
            'is_read' => false,
        ]);

        return response()->json([
            'status' => 'created',
            'application' => $application,
        ], 201);
    }

    public function updateStatus(Request $request, string $applicationId): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            $user = User::where('role', 'provider')
                ->whereHas('providerProfile', static fn ($q) => $q->where('verification_status', 'verified'))
                ->first();
        }

        if (! $user || $user->role !== 'provider' || ! $user->providerProfile) {
            return response()->json(['message' => 'غير مصرح لك بتحديث حالة الطلبات.'], 403);
        }

        $application = Application::with(['opportunity'])
            ->where('application_id', $applicationId)
            ->firstOrFail();

        if ($application->opportunity->provider_id !== $user->providerProfile->provider_id) {
            return response()->json(['message' => 'هذا الطلب لا يخص فرصتك المنشورة.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'shortlisted', 'accepted', 'rejected'])],
        ]);

        $application->update([
            'status' => $validated['status'],
        ]);

        Notification::create([
            'user_id' => $application->citizen_id,
            'title' => 'تحديث حالة طلب التقديم',
            'message_body' => 'تم تحديث حالة طلبك إلى: ' . $validated['status'],
            'channel' => 'in_app',
            'is_read' => false,
        ]);

        return response()->json([
            'status' => 'updated',
            'application' => $application,
        ]);
    }
}