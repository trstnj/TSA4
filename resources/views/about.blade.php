<x-guest-layout>
    <div class="text-center">
        <h1 class="text-2xl font-bold mb-4">About Tasks for Today</h1>
        <p class="text-gray-700 dark:text-gray-300 mb-5">
            Tasks for Today is a Laravel application for organizing
            daily activities, tracking progress, and managing completed tasks.
        </p>
        <a href="{{ route('tasks.index') }}" class="text-indigo-600 underline">
            View Tasks
        </a>
    </div>
</x-guest-layout>
