<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ $jobVacancy->title   }} - Job Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}" class="text-indigo-500  mb-6 inline-block hover:underline">← Back to Jobs</a>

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
                    <div>
                        <a href="{{ route('job-vacancies.apply', $jobVacancy->id) }}" 
                        class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 transition">
                            Apply Now
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mt-6">
                <div class="col-span-2">
                    <h2 class="text-lg font-bold text-white mb-4">Job Description</h2>
                    <p class="text-gray-400 mb-6">{{ $jobVacancy->description }}</p>
                </div>
                <div class="col-span-1">
                    <h2 class="text-xl font-bold text-white mb-4">Job Overview</h2>
                    <div class="bg-gray-900 rounded-lg p-6 space-y-4">
                        <div class="flex justify-between">
                            <p class="text-gray-400">Published Date</p>
                            <p class="text-white">{{ $jobVacancy->created_at->format('M d, Y') }}</p>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-gray-400">Company</p>
                            <p class="text-white">{{ $jobVacancy->company->name }}</p>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-gray-400">Location</p>
                            <p class="text-white">{{ $jobVacancy->location }}</p>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-gray-400">Salary</p>
                            <p class="text-white">{{ '$'. number_format($jobVacancy->salary) }}</p>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-gray-400">Type</p>
                            <p class="text-white">{{ $jobVacancy->type }}</p>
                        </div>
                        <div class="flex justify-between">
                            <p class="text-gray-400">Category</p>
                            <p class="text-white">{{ $jobVacancy->jobCategory->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>