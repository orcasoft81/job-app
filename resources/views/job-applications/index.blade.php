<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('My Applications') }}
        </h2>
    </x-slot>
    <!-- Validate session -->
     @if (session('success'))
        <div class="bg-indigo-600 border text-white px-4 py-3 rounded-md relative mb-4" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

     <div class="py-12">
        <div class="bg-black shadow-lg rounded-lg p-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @forelse ($jobApplications as $jobApplication)
                <div class="bg-gray-900 p-4 rounded-lg">
                    <h3 class="text-lg font-bold text-white mb-2">{{ $jobApplication->jobVacancy->title }}</h3>
                    <p class="text-sm text-gray-300 mb-2">Company: {{ $jobApplication->jobVacancy->company->name }}</p>
                    <p class="text-xs">{{ $jobApplication->jobVacancy->location }}</p>

                    <div class=" flex items-center justify-between ">
                        <p class="text-sm text-gray-300 mb-2">Applied on: {{ $jobApplication->created_at->format('F j, Y') }}</p>
                        <p class="text-sm mb-2 px-3 py-1 bg-blue-600 text-white rounded-md">Status: {{ $jobApplication->jobVacancy->type }}</p>
                    </div>
                    <div class="flex items-center gap-2 ">
                        <span>Applied with: {{ $jobApplication->resume->filename }}</span>
                        <a href="{{ Storage::disk('cloud')->url($jobApplication->resume->fileUrl) }}" target="_blank" class="text-indigo-400 hover:underline">View Resume</a>
                    </div>

                    <div class="flex flex-start flex-col gap-2 mt-4">
                        <div class="flex items-center gap-2">
                            @php
                                $statusClass=match($jobApplication->status){
                                    'pending'=>'bg-yellow-500',
                                    'rejected'=>'bg-red-500',
                                    'accepted'=>'bg-green-500',
                                };
                            @endphp
                            <p class="text-sm {{ $statusClass}} w-fit p-2 rounded-md" >status: {{ $jobApplication->status }}</p>
                            <p class="text-sm bg-indigo-600 text-white p-2 rounded-md w-fit"> 
                                Score: {{ $jobApplication->aiGeneratedScore }}</p>
                        </div>
                        <h4 class="text-md font-bold">AI Feedback</h4>
                        <p class="text-sm"> Feedback: {{ $jobApplication->aiGeneratedFeedback }}</p>
                    </div>
                </div>
            @empty
                <p class="text-gray-300">You have not applied to any jobs yet.</p>
            @endforelse

            <!-- Pagination Links -->
            <div class="mt-6">
                {{ $jobApplications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>