<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProviderProfile;
use App\Models\RecoveryProfile;
use App\Models\SpecialistProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OnboardingController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'phone_number' => ['required', 'string', 'max:20', 'unique:users,phone_number'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['citizen', 'specialist', 'provider'])],

            // Citizen fields
            'priority_tracks' => ['nullable', 'array'],
            'priority_tracks.*' => [Rule::in(['psych', 'career', 'living'])],
            'needs_description' => ['nullable', 'string'],
            'skills_qualifications' => ['nullable', 'array'],
            'skills_qualifications.*' => ['string', 'max:80'],
            'location_area' => ['nullable', 'string', 'max:100'],
            'data_sharing_consent' => ['nullable', 'boolean'],

            // Specialist fields
            'specialty_type' => ['required_if:role,specialist', Rule::in(['psychological', 'social', 'career'])],
            'license_number' => ['nullable', 'string', 'max:80'],
            'credentials_doc_url' => ['required_if:role,specialist', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],

            // Provider fields
            'entity_name' => ['required_if:role,provider', 'string', 'max:150'],
            'entity_type' => ['required_if:role,provider', Rule::in(['company', 'ngo', 'local_initiative'])],
            'registration_doc_url' => ['required_if:role,provider', 'string', 'max:255'],
        ]);

        $result = DB::transaction(function () use ($validated) {
            $user = User::create([
                'full_name' => $validated['full_name'],
                'phone_number' => $validated['phone_number'],
                'email' => $validated['email'] ?? null,
                'password_hash' => $validated['password'],
                'role' => $validated['role'],
                'account_status' => 'active',
            ]);

            $profile = null;

            if ($validated['role'] === 'citizen') {
                $profile = RecoveryProfile::create([
                    'user_id' => $user->user_id,
                    'priority_tracks' => $validated['priority_tracks'] ?? ['psych'],
                    'needs_description' => $validated['needs_description'] ?? null,
                    'skills_qualifications' => $validated['skills_qualifications'] ?? [],
                    'location_area' => $validated['location_area'] ?? null,
                    'data_sharing_consent' => (bool) ($validated['data_sharing_consent'] ?? false),
                ]);
            } elseif ($validated['role'] === 'specialist') {
                $profile = SpecialistProfile::create([
                    'user_id' => $user->user_id,
                    'specialty_type' => $validated['specialty_type'],
                    'license_number' => $validated['license_number'] ?? null,
                    'credentials_doc_url' => $validated['credentials_doc_url'],
                    'bio' => $validated['bio'] ?? null,
                    'verification_status' => 'pending',
                ]);
            } elseif ($validated['role'] === 'provider') {
                $profile = ProviderProfile::create([
                    'user_id' => $user->user_id,
                    'entity_name' => $validated['entity_name'],
                    'entity_type' => $validated['entity_type'],
                    'registration_doc_url' => $validated['registration_doc_url'],
                    'verification_status' => 'pending',
                ]);
            }

            $token = $user->createToken('gazaheal-api')->plainTextToken;

            return [
                'user' => $user,
                'profile' => $profile,
                'token' => $token,
            ];
        });

        return response()->json([
            'status' => 'created',
            'message' => $validated['role'] === 'citizen'
                ? 'تم إنشاء الحساب وملف التعافي بنجاح.'
                : 'تم استلام طلب التسجيل؛ حسابك بانتظار التحقق والاعتماد الإداري.',
            'data' => $result,
        ], 201);
    }
}