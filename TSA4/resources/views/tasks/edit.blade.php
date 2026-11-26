
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Edit Task
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                    Update Task
                </h1>

                <form method="POST"
                      action="{{ route('tasks.update', $task) }}"
                      class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title"
                            class="block font-medium text-gray-700 dark:text-gray-200">
                            Task Title *
                        </label>

                        <input type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $task->title) }}"
                            maxlength="150"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 dark:bg-gray-700 dark:text-white">

                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description"
                            class="block font-medium text-gray-700 dark:text-gray-200">
                            Description
                        </label>

                        <textarea name="description"
                            id="description"
                            rows="4"
                            maxlength="2000"
                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 dark:bg-gray-700 dark:text-white">{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="due_date"
                            class="block font-medium text-gray-700 dark:text-gray-200">
                            Due Date
                        </label>

                        <input type="date"
                            name="due_date"
                            id="due_date"
                            value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 dark:bg-gray-700 dark:text-white">

                        @error('due_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status"
                            class="block font-medium text-gray-700 dark:text-gray-200">
                            Status *
                        </label>

                        <select name="status"
                            id="status"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-gray-900 dark:bg-gray-700 dark:text-white">

                            <option value="pending"
                                @selected(old('status', $task->status) === 'pending')>
                                Pending
                            </option>

                            <option value="in_progress"
                                @selected(old('status', $task->status) === 'in_progress')>
                                In Progress
                            </option>

                            <option value="done"
                                @selected(old('status', $task->status) === 'done')>
                                Done
                            </option>
                        </select>

                        @error('status')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-2 rounded-md">
                            Update Task
                        </button>

                        <a href="{{ route('tasks.index') }}"
                            class="text-gray-600 dark:text-gray-300 hover:underline">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
