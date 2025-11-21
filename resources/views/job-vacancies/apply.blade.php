<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $jobVacancy->title   }} - Apply
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('job-vacancies.show', $jobVacancy->id) }}" class="text-indigo-500  mb-6 inline-block hover:underline">
                ← Back to Job Details</a>

            <div class="border-b border-white/10 pb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-white mb-2">{{ $jobVacancy->title }}</h1>
                        <p class="text-gray-400 text-md mb-4">{{ $jobVacancy->company->name }} </p>
                        <div class="flex items-center gap-2">
                            <p class="bg-gray-800 text-gray-400 px-2 py-1 rounded-lg text-sm">{{ $jobVacancy->location }}</p>
                            <span class="text-gray-400">*</span>
                            <p class="bg-gray-800 text-gray-400 px-2 py-1 rounded-lg text-sm">{{ '$'. number_format($jobVacancy->salary) }}</p>
                            <span class="text-gray-400">|</span>
                            <p class="bg-gray-800 text-gray-400 px-2 py-1 rounded-lg text-sm">{{ $jobVacancy->type }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('job-vacancies.process-application', $jobVacancy->id) }}" 
                method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
                @csrf

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <!-- Resume Selection -->
                 <div>
                    <h3 class="text-xl font-semibold text-white mb-4">Choose your Resume</h3>
                    <div class="mb-6">
                        <x-input-label for="resume" class="block text-white font-semibold mb-2" value="Select from your uploaded resumes:"/>
                            <!-- list of resumes -->
                             <div class="space-y-4">
                                @forelse($resumes as $resume)
                                    <div class="flex items-center gap-2">
                                        <input 
                                            type="radio" 
                                            name="resume_option" 
                                            id="{{ $resume->id }}" 
                                            value="{{ $resume->id }}" 
                                            class="mr-2"
                                            {{ old('resume_option') == $resume->id ? 'checked' : '' }}
                                            @error ('resume_option') class="border-red-500 text-sm" @else class="border-gray-600" @enderror
                                        />
                                        <x-input-label for="{{ $resume->id }}" class="text-white cursor-pointer">
                                            {{ $resume->filename }} 
                                            <span class="text-gray-400 text-sm">(Last updated : {{ $resume->updated_at->format('M d, Y') }})</span>
                                            <!-- <a href="{{ $resume->fileUrl }}" target="_blank" class="text-indigo-400 hover:underline ml-2">(View)</a> -->
                                        </x-input-label>
                                    </div>
                                @empty
                                    <span class="text-gray-400">No resumes uploaded yet.</span>
                                @endforelse
                             </div>
                    </div>
                 </div>
                <!-- upload new resume -->
                    <div x-data="{ fileName: '',hasError: {{ $errors->has('resume_file') ?'true':'false'}} }" class="mb-6" >
                        <div class="flex items-center">
                            <input 
                                x-ref="newResumeRadio"
                                type="radio" 
                                name="resume_option" 
                                id="new_resume" 
                                value="new_resume" 
                                class="mr-2"
                                {{ old('resume_option') == 'new_resume_'.$resume->id ? 'checked' : '' }}
                                @error ('resume_option') class="border-red-500 text-sm" @else class="border-gray-600" @enderror
                            />
                            <x-input-label class="text-white cursor-pointer" for="new_resume"  value="upload a new resume:"/>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <label for="new_resume_file" class="block text-white cursor-pointer">
                                    <div 
                                    class="border-2 border-dashed border-gray-600 rounded-lg p-4 text-center 
                                    hover:border-blue-500 transition"
                                    :class="{ 'border-blue-500': fileName,'border-red-500': hasError }">
                                        <input @change="fileName = $event.target.files[0].name; $refs.newResumeRadio.checked = true" type="file" name="resume_file" id="new_resume_file" 
                                        accept=".pdf" class="hidden" />
                                        <div class="text-center">
                                            <template x-if="!fileName">
                                                <p class="text-gray-400">Click to upload a PDF resume (Max 5MB)</p>
                                            </template>
                                            <template x-if="fileName">
                                                <div>
                                                    <p x-text="fileName" class="text-green-400 mt-2"></p>
                                                    <p class="text-gray-400 text-sm mg-1">Click to change file</p>
                                                </div>
                                            </template>
                                        </div>
                                </label>

                            </div>

                        </div>
                    </div>
    
                    <!-- Submit Button -->
                    <div>
                        <x-primary-button class="w-full">
                            Apply Now
                        </x-primary-button>
                            
                    </div>
            </form>
        </div>
    </div>
</x-app-layout>