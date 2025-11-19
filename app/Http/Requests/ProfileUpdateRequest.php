<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['string', 'max:255'],
            'email' => ['email', 'max:255', Rule::unique(User::class)->ignore($this->route('user')?->id ?? $this->user()?->id)],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'video_introduction' => ['nullable', 'file', 'mimes:mp4,mov,avi', 'max:51200'],
            'cv_description' => ['nullable', 'string', 'max:2000'],
            'main_job' => ['nullable', 'string', 'max:255'],
            'education' => ['nullable', 'array', 'max:2'],
            'education.*.institution' => ['required_with:education.*', 'string', 'max:255'],
            'education.*.degree' => ['required_with:education.*', 'string', 'max:255'],
            'education.*.field_of_study' => ['required_with:education.*', 'string', 'max:255'],
            'education.*.start_date' => ['required_with:education.*', 'date', 'before_or_equal:today'],
            'education.*.end_date' => ['nullable', 'date', 'after:education.*.start_date'],
            'skills' => ['nullable', 'array'],
            'skills.*.skill_name' => ['required_with:skills.*', 'string', 'max:255'],
            'skills.*.proficiency_level' => ['required_with:skills.*', 'in:beginner,intermediate,advanced,expert'],
            'languages' => ['nullable', 'array'],
            'languages.*.language_name' => ['required_with:languages.*', 'string', 'max:255'],
            'languages.*.proficiency_level' => ['required_with:languages.*', 'in:basic,conversational,fluent,native'],
            'work_experience' => ['nullable', 'array', 'max:3'],
            'work_experience.*.company_name' => ['required_with:work_experience.*', 'string', 'max:255'],
            'work_experience.*.position' => ['required_with:work_experience.*', 'string', 'max:255'],
            'work_experience.*.start_date' => ['required_with:work_experience.*', 'date', 'before_or_equal:today'],
            'work_experience.*.end_date' => ['nullable', 'date', 'after:work_experience.*.start_date'],
            'work_experience.*.current_job' => ['boolean'],
        ];
    }
}
