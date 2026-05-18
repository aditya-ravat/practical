<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Roles') }}
            </h2>
            <a href="{{ route('roles.create') }}"
                class="text-white bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded">Create
                Role</a>
        </div>
    </x-slot>
    <x-slot>
        <div class="container max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card text-white">
                <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                    {{ $dataTable->table(['class' => 'min-w-full divide-y divide-gray-200 dark:divide-gray-700']) }}
                </div>
            </div>
        </div>
        {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
    </x-slot>





</x-app-layout>
