<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OpportunityController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $category = $request->query('category');
        $user = $request->user('sanctum');

        $citizenSkills = [];
        if ($user && $user->role === 'citizen' && $user->recoveryProfile) {
            $citizenSkills = array_map(
                static fn ($skill) => mb_strtolower(trim((string) $skill)),
                $user->recoveryProfile->skills_qualifications ?? []
            );
        }

        $query = Opportunity::query()
            ->where('status', 'open')
            ->whereDate('deadline', '>=', now()->toDateString())
            ->whereHas('provider', static function ($q) {
                $q->where('verification_status', 'verified');
            })
            ->with(['provider:provider_id,entity_name,entity_type']);

        if (in_array($category, ['remote_job', 'training', 'local_project', 'living_aid'], true)) {
            $query->where('category', $category);
        }

        $opportunities = $query->orderBy('deadline')->get()->map(function (Opportunity $opp) use ($citizenSkills) {
            $required = array_map(
                static fn ($skill) => mb_strtolower(trim((string) $skill)),
                $opp->required_skills ?? []
            );

            $matchScore = null;
            if (! empty($required)) {
                $matchedCount = count(array_intersect($citizenSkills, $required));
                $matchScore = round(($matchedCount / count($required)) * 100, 2);
            }

            return [
                'opportunity_id' => $opp->opportunity_id,
                'title' => $opp->title,
                'category' => $opp->category,
                'description' => $opp->description,
                'required_skills' => $opp->required_skills ?? [],
                'deadline' => $opp->deadline?->toDateString(),
                'status' => $opp->status,
                'provider' => $opp->provider,
                'match_score' => $matchScore,
            ];
        });

        if ($citizenSkills !== []) {
            $opportunities = $opportunities->sortByDesc(static fn ($item) => $item['match_score'] ?? -1)->values();
        }

        return response()->json([
            'status' => 'ok',
            'opportunities' => $opportunities,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->role !== 'provider') {
            return response()->json(['message' => 'غير مصرح لك بنشر الفرص.'], 403);
        }

        $provider = $user->providerProfile;
        if (! $provider || $provider->verification_status !== 'verified') {
            return response()->json([
                'message' => 'يجب اعتماد ملف الجهة إدارياً قبل نشر الفرص والمبادرات.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', Rule::in(['remote_job', 'training', 'local_project', 'living_aid'])],
            'description' => ['required', 'string'],
            'required_skills' => ['nullable', 'array'],
            'required_skills.*' => ['string', 'max:80'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $opportunity = Opportunity::create([
            'provider_id' => $provider->provider_id,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'required_skills' => $validated['required_skills'] ?? [],
            'deadline' => $validated['deadline'],
            'status' => 'open',
        ]);

        return response()->json([
            'status' => 'created',
            'opportunity' => $opportunity,
        ], 201);
    }
}