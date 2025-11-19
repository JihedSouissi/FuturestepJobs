<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Models\UserEducation;
use App\Models\UserSkill;
use App\Models\UserLanguage;
use App\Models\UserWorkExperience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function index(): View
    {
        $users = User::with(['educations', 'skills', 'languages', 'workExperiences'])
                     ->get();

        return view('Authentificated.Users', compact('users'));
    }

    /**
     * Display a specific user's profile.
     */
    public function showUser(User $user): View
    {
        $user->load(['educations', 'skills', 'languages', 'workExperiences', 'applications.job']);
        return view('Authentificated.Profile', compact('user'));
    }

    /**
     * Display the authenticated user's profile.
     */
    public function show(Request $request): View
    {
        /** @var User $user */
        $user = User::with(['educations', 'skills', 'languages', 'workExperiences', 'applications.job'])
                   ->findOrFail(Auth::id());

        return view('Authentificated.Profile', compact('user'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        /** @var User $user */
        $user = User::with(['educations', 'skills', 'languages', 'workExperiences', 'applications.job'])
                   ->findOrFail(Auth::id());

        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($user, $validated, $request) {
            // Handle file uploads
            $validated = $this->handleFileUploads($request, $user, $validated);

            // Update basic user information
            $user->fill($validated);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            // Update related profile data
            $this->updateProfileRelationships($user, $request);
        });

        return Redirect::route('profile.show')->with('status', 'profile-updated');
    }

    /**
     * Handle file uploads for profile picture and video.
     */
    private function handleFileUploads(Request $request, User $user, array $validated): array
    {
        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $validated['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        // Handle video introduction upload
        if ($request->hasFile('video_introduction')) {
            // Delete old video if exists
            if ($user->video_introduction && Storage::disk('public')->exists($user->video_introduction)) {
                Storage::disk('public')->delete($user->video_introduction);
            }
            $validated['video_introduction'] = $request->file('video_introduction')->store('videos', 'public');
        }

        return $validated;
    }

    /**
     * Update all profile relationships using efficient Eloquent methods.
     */
    private function updateProfileRelationships(User $user, Request $request): void
    {
        // Update education (max 2)
        if ($request->has('education')) {
            $this->syncEducation($user, $request->input('education', []));
        }

        // Update skills
        if ($request->has('skills')) {
            $this->syncSkills($user, $request->input('skills', []));
        }

        // Update languages
        if ($request->has('languages')) {
            $this->syncLanguages($user, $request->input('languages', []));
        }

        // Update work experience (max 3)
        if ($request->has('work_experience')) {
            $this->syncWorkExperience($user, $request->input('work_experience', []));
        }
    }

    /**
     * Sync education records (max 2).
     */
    private function syncEducation(User $user, array $educationData): void
    {
        $validEducation = collect($educationData)
            ->filter(fn($edu) => !empty(array_filter($edu)))
            ->take(2) // Limit to 2 entries
            ->map(function ($edu) use ($user) {
                return array_merge($edu, ['user_id' => $user->id]);
            })
            ->toArray();

        // Delete existing and create new (simple approach for limited data)
        $user->educations()->delete();
        if (!empty($validEducation)) {
            $user->educations()->createMany($validEducation);
        }
    }

    /**
     * Sync skills records.
     */
    private function syncSkills(User $user, array $skillsData): void
    {
        $validSkills = collect($skillsData)
            ->filter(fn($skill) => !empty($skill['skill_name'] ?? ''))
            ->map(function ($skill) use ($user) {
                return array_merge($skill, ['user_id' => $user->id]);
            })
            ->toArray();

        $user->skills()->delete();
        if (!empty($validSkills)) {
            $user->skills()->createMany($validSkills);
        }
    }

    /**
     * Sync languages records.
     */
    private function syncLanguages(User $user, array $languagesData): void
    {
        $validLanguages = collect($languagesData)
            ->filter(fn($lang) => !empty($lang['language_name'] ?? ''))
            ->map(function ($lang) use ($user) {
                return array_merge($lang, ['user_id' => $user->id]);
            })
            ->toArray();

        $user->languages()->delete();
        if (!empty($validLanguages)) {
            $user->languages()->createMany($validLanguages);
        }
    }

    /**
     * Sync work experience records (max 3).
     */
    private function syncWorkExperience(User $user, array $workData): void
    {
        $validWork = collect($workData)
            ->filter(fn($work) => !empty(array_filter($work)))
            ->take(3) // Limit to 3 entries
            ->map(function ($work) use ($user) {
                return array_merge($work, ['user_id' => $user->id]);
            })
            ->toArray();

        $user->workExperiences()->delete();
        if (!empty($validWork)) {
            $user->workExperiences()->createMany($validWork);
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        /** @var User $user */
        $user = $request->user();

        DB::transaction(function () use ($user) {
            // Clean up files
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            if ($user->video_introduction && Storage::disk('public')->exists($user->video_introduction)) {
                Storage::disk('public')->delete($user->video_introduction);
            }

            Auth::logout();
            $user->delete();
        });

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
