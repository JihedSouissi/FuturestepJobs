<section>
    @php /** @var \App\Models\User $user */ @endphp
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Edit Profile') }}
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            {{ __("Update your profile information to showcase your skills and experience.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Basic Information -->
        <div class="card-bg p-6 rounded-lg border border-gray-700 hover:border-yellow-400 transition-all duration-300">
            <h3 class="text-lg font-semibold text-white mb-4">Basic Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="main_job" :value="__('Main Job/Profession')" />
                    <x-text-input id="main_job" name="main_job" type="text" class="mt-1 block w-full" :value="old('main_job', $user->main_job)" autocomplete="organization-title" />
                    <x-input-error class="mt-2" :messages="$errors->get('main_job')" />
                </div>
            </div>
        </div>

        <!-- Profile Picture and Video -->
        <div class="card-bg p-6 rounded-lg border border-gray-700 hover:border-yellow-400 transition-all duration-300">
            <h3 class="text-lg font-semibold text-white mb-4">Media</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="profile_picture" :value="__('Profile Picture')" />
                    <input id="profile_picture" name="profile_picture" type="file" class="mt-1 block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-400 file:text-gray-900 hover:file:bg-yellow-300" accept="image/*" />
                    <p class="mt-1 text-xs text-gray-400">PNG, JPG, GIF up to 2MB</p>
                    @if(optional($user)->profile_picture)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . optional($user)->profile_picture) }}" alt="Current profile picture" class="w-20 h-20 object-cover rounded-full">
                        </div>
                    @endif
                    <x-input-error class="mt-2" :messages="$errors->get('profile_picture')" />
                </div>

                <div>
                    <x-input-label for="video_introduction" :value="__('Video Introduction')" />
                    <input id="video_introduction" name="video_introduction" type="file" class="mt-1 block w-full text-sm text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-400 file:text-gray-900 hover:file:bg-yellow-300" accept="video/*" />
                    <p class="mt-1 text-xs text-gray-400">MP4, MOV, AVI up to 50MB</p>
                    @if(optional($user)->video_introduction)
                        <div class="mt-2">
                            <video class="w-32 h-20 object-cover rounded" controls>
                                <source src="{{ asset('storage/' . optional($user)->video_introduction) }}" type="video/mp4">
                            </video>
                        </div>
                    @endif
                    <x-input-error class="mt-2" :messages="$errors->get('video_introduction')" />
                </div>
            </div>
        </div>

        <!-- Professional Summary -->
        <div class="card-bg p-6 rounded-lg border border-gray-700 hover:border-yellow-400 transition-all duration-300">
            <h3 class="text-lg font-semibold text-white mb-4">Professional Summary</h3>
            <div>
                <x-input-label for="cv_description" :value="__('Tell us about yourself')" />
                <textarea id="cv_description" name="cv_description" rows="4" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-800 text-white" placeholder="Describe your professional background, skills, and career goals...">{{ old('cv_description', optional($user)->cv_description) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('cv_description')" />
            </div>
        </div>

        <!-- Education (Limited to 2) -->
        <div class="card-bg p-6 rounded-lg border border-gray-700 hover:border-yellow-400 transition-all duration-300">
            <h3 class="text-lg font-semibold text-white mb-4">Education</h3>
            <div id="education-container" class="space-y-4">
                @php
                    $educations = optional($user)->educations()->take(2)->get();
                @endphp
                @foreach($educations as $index => $education)
                <div class="education-entry p-4 bg-gray-800 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label :value="__('Institution')" />
                            <x-text-input name="education[{{ $index }}][institution]" type="text" class="mt-1 block w-full" :value="$education->institution" />
                        </div>
                        <div>
                            <x-input-label :value="__('Degree')" />
                            <x-text-input name="education[{{ $index }}][degree]" type="text" class="mt-1 block w-full" :value="$education->degree" />
                        </div>
                        <div>
                            <x-input-label :value="__('Field of Study')" />
                            <x-text-input name="education[{{ $index }}][field_of_study]" type="text" class="mt-1 block w-full" :value="$education->field_of_study" />
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="flex-1">
                                <x-input-label :value="__('Start Date')" />
                                <x-text-input name="education[{{ $index }}][start_date]" type="date" class="mt-1 block w-full" :value="$education->start_date?->format('Y-m-d')" />
                            </div>
                            <div class="flex-1">
                                <x-input-label :value="__('End Date')" />
                                <x-text-input name="education[{{ $index }}][end_date]" type="date" class="mt-1 block w-full" :value="$education->end_date?->format('Y-m-d')" />
                            </div>
                        </div>
                    </div>
                    <button type="button" class="remove-education mt-3 text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                </div>
                @endforeach
            </div>
            @if($educations->count() < 2)
            <button type="button" id="add-education" class="mt-4 main-btn font-bold py-2 px-4 rounded">Add Education</button>
            @endif
        </div>

        <!-- Skills -->
        <div class="card-bg p-6 rounded-lg border border-gray-700 hover:border-yellow-400 transition-all duration-300">
            <h3 class="text-lg font-semibold text-white mb-4">Skills</h3>
            <div id="skills-container" class="space-y-3">
                @php $skills = optional($user)->skills()->get(); @endphp
                @foreach($skills as $index => $skill)
                <div class="skill-entry flex gap-4 items-end">
                    <div class="flex-1">
                        <x-input-label :value="__('Skill Name')" />
                        <x-text-input name="skills[{{ $index }}][skill_name]" type="text" class="mt-1 block w-full" :value="$skill->skill_name" />
                    </div>
                    <div class="flex-1">
                        <x-input-label :value="__('Level')" />
                        <select name="skills[{{ $index }}][proficiency_level]" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-800 text-white">
                            <option value="beginner" {{ $skill->proficiency_level == 'beginner' ? 'selected' : '' }}>Beginner</option>
                            <option value="intermediate" {{ $skill->proficiency_level == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                            <option value="advanced" {{ $skill->proficiency_level == 'advanced' ? 'selected' : '' }}>Advanced</option>
                            <option value="expert" {{ $skill->proficiency_level == 'expert' ? 'selected' : '' }}>Expert</option>
                        </select>
                    </div>
                    <button type="button" class="remove-skill text-red-600 hover:text-red-800 font-medium">Remove</button>
                </div>
                @endforeach
            </div>
            <button type="button" id="add-skill" class="mt-4 main-btn font-bold py-2 px-4 rounded">Add Skill</button>
        </div>

        <!-- Languages -->
        <div class="card-bg p-6 rounded-lg border border-gray-700 hover:border-yellow-400 transition-all duration-300">
            <h3 class="text-lg font-semibold text-white mb-4">Languages</h3>
            <div id="languages-container" class="space-y-3">
                @php $languages = optional($user)->languages()->get(); @endphp
                @foreach($languages as $index => $language)
                <div class="language-entry flex gap-4 items-end">
                    <div class="flex-1">
                        <x-input-label :value="__('Language')" />
                        <x-text-input name="languages[{{ $index }}][language_name]" type="text" class="mt-1 block w-full" :value="$language->language_name" />
                    </div>
                    <div class="flex-1">
                        <x-input-label :value="__('Proficiency')" />
                        <select name="languages[{{ $index }}][proficiency_level]" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-800 text-white">
                            <option value="basic" {{ $language->proficiency_level == 'basic' ? 'selected' : '' }}>Basic</option>
                            <option value="conversational" {{ $language->proficiency_level == 'conversational' ? 'selected' : '' }}>Conversational</option>
                            <option value="fluent" {{ $language->proficiency_level == 'fluent' ? 'selected' : '' }}>Fluent</option>
                            <option value="native" {{ $language->proficiency_level == 'native' ? 'selected' : '' }}>Native</option>
                        </select>
                    </div>
                    <button type="button" class="remove-language text-red-600 hover:text-red-800 font-medium">Remove</button>
                </div>
                @endforeach
            </div>
            <button type="button" id="add-language" class="mt-4 main-btn font-bold py-2 px-4 rounded">Add Language</button>
        </div>

        <!-- Work Experience (Limited to 3) -->
        <div class="card-bg p-6 rounded-lg border border-gray-700 hover:border-yellow-400 transition-all duration-300">
            <h3 class="text-lg font-semibold text-white mb-4">Work Experience</h3>
            <div id="work-experience-container" class="space-y-4">
                @php
                    $workExperiences = optional($user)->workExperiences()->take(3)->get();
                @endphp
                @foreach($workExperiences as $index => $work)
                <div class="work-experience-entry p-4 bg-gray-800 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label :value="__('Company Name')" />
                            <x-text-input name="work_experience[{{ $index }}][company_name]" type="text" class="mt-1 block w-full" :value="$work->company_name" />
                        </div>
                        <div>
                            <x-input-label :value="__('Position')" />
                            <x-text-input name="work_experience[{{ $index }}][position]" type="text" class="mt-1 block w-full" :value="$work->position" />
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="flex-1">
                                <x-input-label :value="__('Start Date')" />
                                <x-text-input name="work_experience[{{ $index }}][start_date]" type="date" class="mt-1 block w-full" :value="$work->start_date?->format('Y-m-d')" />
                            </div>
                            <div class="flex-1">
                                <x-input-label :value="__('End Date')" />
                                <x-text-input name="work_experience[{{ $index }}][end_date]" type="date" class="mt-1 block w-full" :value="$work->end_date?->format('Y-m-d')" />
                            </div>
                        </div>
                        <div class="flex items-center">
                            <input type="hidden" name="work_experience[{{ $index }}][current_job]" value="0">
                            <input id="current_job_{{ $index }}" name="work_experience[{{ $index }}][current_job]" type="checkbox" value="1" {{ $work->current_job ? 'checked' : '' }} class="rounded border-gray-600 text-yellow-400 shadow-sm focus:ring-yellow-400">
                            <label for="current_job_{{ $index }}" class="ml-2 text-sm text-gray-300">Current Job</label>
                        </div>
                    </div>
                    <button type="button" class="remove-work-experience mt-3 text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                </div>
                @endforeach
            </div>
            @if($workExperiences->count() < 3)
            <button type="button" id="add-work-experience" class="mt-4 main-btn font-bold py-2 px-4 rounded">Add Work Experience</button>
            @endif
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <div class="bg-yellow-500/20 p-4 rounded-lg border border-yellow-400">
            <p class="text-sm text-yellow-400">
                {{ __('Your email address is unverified.') }}

                <button form="send-verification" class="underline text-sm text-yellow-300 hover:text-yellow-200 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-400 ml-1">
                    {{ __('Click here to re-send the verification email.') }}
                </button>
            </p>

            @if (session('status') === 'verification-link-sent')
                <p class="mt-2 font-medium text-sm text-green-400">
                    {{ __('A new verification link has been sent to your email address.') }}
                </p>
            @endif
        </div>
        @endif

        <div class="flex items-center gap-4 pt-4">
            <x-primary-button>{{ __('Save Profile') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-400 font-medium"
                >{{ __('Profile saved successfully.') }}</p>
            @endif
        </div>
    </form>

    <script>
        // Education management (max 2)
        @php $educationCount = $user->educations()->count(); @endphp
        let educationIndex = {{ $educationCount }};
        document.getElementById('add-education')?.addEventListener('click', function() {
            if (educationIndex >= 2) return;
            const container = document.getElementById('education-container');
            const newEntry = document.createElement('div');
            newEntry.className = 'education-entry p-4 bg-gray-800 rounded-lg';
            newEntry.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Institution</label>
                        <input name="education[${educationIndex}][institution]" type="text" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Degree</label>
                        <input name="education[${educationIndex}][degree]" type="text" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Field of Study</label>
                        <input name="education[${educationIndex}][field_of_study]" type="text" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-300">Start Date</label>
                            <input name="education[${educationIndex}][start_date]" type="date" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-300">End Date</label>
                            <input name="education[${educationIndex}][end_date]" type="date" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                        </div>
                    </div>
                </div>
                <button type="button" class="remove-education mt-3 text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
            `;
            container.appendChild(newEntry);
            educationIndex++;
            if (educationIndex >= 2) this.style.display = 'none';
            attachRemoveListeners();
        });

        // Skills management
        @php $skillCount = $user->skills()->count(); @endphp
        let skillIndex = {{ $skillCount }};
        document.getElementById('add-skill').addEventListener('click', function() {
            const container = document.getElementById('skills-container');
            const newEntry = document.createElement('div');
            newEntry.className = 'skill-entry flex gap-4 items-end';
            newEntry.innerHTML = `
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-300">Skill Name</label>
                    <input name="skills[${skillIndex}][skill_name]" type="text" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-300">Level</label>
                    <select name="skills[${skillIndex}][proficiency_level]" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-800 text-white">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                        <option value="expert">Expert</option>
                    </select>
                </div>
                <button type="button" class="remove-skill text-red-600 hover:text-red-800 font-medium">Remove</button>
            `;
            container.appendChild(newEntry);
            skillIndex++;
            attachRemoveListeners();
        });

        // Languages management
        @php $languageCount = $user->languages()->count(); @endphp
        let languageIndex = {{ $languageCount }};
        document.getElementById('add-language').addEventListener('click', function() {
            const container = document.getElementById('languages-container');
            const newEntry = document.createElement('div');
            newEntry.className = 'language-entry flex gap-4 items-end';
            newEntry.innerHTML = `
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-300">Language</label>
                    <input name="languages[${languageIndex}][language_name]" type="text" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                </div>
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-300">Proficiency</label>
                    <select name="languages[${languageIndex}][proficiency_level]" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-800 text-white">
                        <option value="basic">Basic</option>
                        <option value="conversational">Conversational</option>
                        <option value="fluent">Fluent</option>
                        <option value="native">Native</option>
                    </select>
                </div>
                <button type="button" class="remove-language text-red-600 hover:text-red-800 font-medium">Remove</button>
            `;
            container.appendChild(newEntry);
            languageIndex++;
            attachRemoveListeners();
        });

        // Work experience management (max 3)
        @php $workExperienceCount = $user->workExperiences()->count(); @endphp
        let workExperienceIndex = {{ $workExperienceCount }};
        document.getElementById('add-work-experience')?.addEventListener('click', function() {
            if (workExperienceIndex >= 3) return;
            const container = document.getElementById('work-experience-container');
            const newEntry = document.createElement('div');
            newEntry.className = 'work-experience-entry p-4 bg-gray-800 rounded-lg';
            newEntry.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Company Name</label>
                        <input name="work_experience[${workExperienceIndex}][company_name]" type="text" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300">Position</label>
                        <input name="work_experience[${workExperienceIndex}][position]" type="text" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-300">Start Date</label>
                            <input name="work_experience[${workExperienceIndex}][start_date]" type="date" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-300">End Date</label>
                            <input name="work_experience[${workExperienceIndex}][end_date]" type="date" class="mt-1 block w-full border-gray-600 focus:border-yellow-400 focus:ring-yellow-400 rounded-md shadow-sm bg-gray-700 text-white">
                        </div>
                    </div>
                    <div class="flex items-center">
                        <input type="hidden" name="work_experience[${workExperienceIndex}][current_job]" value="0">
                        <input id="current_job_${workExperienceIndex}" name="work_experience[${workExperienceIndex}][current_job]" type="checkbox" value="1" class="rounded border-gray-600 text-yellow-400 shadow-sm focus:ring-yellow-400">
                        <label for="current_job_${workExperienceIndex}" class="ml-2 text-sm text-gray-300">Current Job</label>
                    </div>
                </div>
                <button type="button" class="remove-work-experience mt-3 text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
            `;
            container.appendChild(newEntry);
            workExperienceIndex++;
            if (workExperienceIndex >= 3) this.style.display = 'none';
            attachRemoveListeners();
        });

        function attachRemoveListeners() {
            document.querySelectorAll('.remove-education').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.education-entry').remove();
                    educationIndex--;
                    const addBtn = document.getElementById('add-education');
                    if (addBtn && educationIndex < 2) addBtn.style.display = 'inline-block';
                });
            });

            document.querySelectorAll('.remove-skill').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.skill-entry').remove();
                });
            });

            document.querySelectorAll('.remove-language').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.language-entry').remove();
                });
            });

            document.querySelectorAll('.remove-work-experience').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.work-experience-entry').remove();
                    workExperienceIndex--;
                    const addBtn = document.getElementById('add-work-experience');
                    if (addBtn && workExperienceIndex < 3) addBtn.style.display = 'inline-block';
                });
            });
        }

        attachRemoveListeners();
    </script>
</section>
