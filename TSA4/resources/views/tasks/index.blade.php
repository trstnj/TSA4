<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Tasks for Today
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">

                @if(session('success'))
                    <div class="mb-5 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Task List
                    </h1>

                    @auth
                        <a href="{{ route('tasks.create') }}"
                           class="bg-indigo-600 text-white px-4 py-2 rounded">
                            Add Task
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-indigo-500 underline">
                            Log in to manage tasks
                        </a>
                    @endauth
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-gray-800 dark:text-gray-200">
                        <thead>
                            <tr class="border-b dark:border-gray-600">
                                <th class="p-3">Title</th>
                                <th class="p-3">Description</th>
                                <th class="p-3">Due Date</th>
                                <th class="p-3">Status</th>
                                @auth
                                    <th class="p-3">Actions</th>
                                @endauth
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tasks as $task)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="p-3 font-medium">{{ $task->title }}</td>
                                    <td class="p-3">{{ $task->description ?: '-' }}</td>
                                    <td class="p-3">
                                        {{ $task->due_date?->format('M d, Y') ?? '-' }}
                                    </td>
                                    <td class="p-3">
                                        {{ ucwords(str_replace('_', ' ', $task->status)) }}
                                    </td>
                                    @auth
                                        <td class="p-3">
                                            <div class="flex gap-3 items-center">
                                                <a href="{{ route('tasks.edit', $task) }}"
                                                   class="text-indigo-500 underline">
                                                    Edit
                                                </a>

                                                <form action="{{ route('tasks.destroy', $task) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Archive this task?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="text-red-500 underline">
                                                        Archive
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endauth
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center">
                                        No active tasks found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
