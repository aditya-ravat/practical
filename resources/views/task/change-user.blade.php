<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Change Assignee') }}
            </h2>
        </div>
    </x-slot>
    <x-slot>
        <div class="container max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card gap-3">
                <form action="{{ route('task.store-user', $task->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="max-w-7xl w-full p-10 rounded-xl shadow-lg z-10">
                        <div class="grid gap-8 grid">
                            <div class="w-full flex flex-col mb-3">
                                <label class="font-semibold text-white py-2">Assign User*</label>
                                <select
                                    class="block w-full bg-white dark:bg-gray-800 shadow border border-grey-lighter rounded-lg h-10 px-4 md:w-full "
                                    name="assigned_user_id">
                                    <option value="">Seleted User</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            @if (($task->assigned_user_id ?? old('assigned_user_id')) == $user->id) selected @endif>
                                            {{ $user->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-white">{{ $errors->first('assigned_user_id') }}</span>

                            </div>
                            <div class="mt-5 text-right md:space-x-3 md:block flex justify-end mt-3 gap-3">
                                <button type="submit"
                                    class="mb-2 md:mb-0 px-5 py-2 text-sm shadow-sm font-medium tracking-wider border text-white rounded-full hover:shadow-lg hover:bg-gray-100">Save</button>
                                <button
                                    class="mb-2 md:mb-0 px-5 py-2 text-sm shadow-sm font-medium tracking-wider border text-white rounded-full hover:shadow-lg hover:bg-gray-100">
                                    Cancel </button>
                            </div>
                        </div>
                    </div>
            </div>
    </x-slot>





</x-app-layout>
