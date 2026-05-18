<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Role Edit') }}
            </h2>
        </div>
    </x-slot>
    <x-slot>
        <div class="container max-w-7xl mx-auto sm:px-6 lg:px-8 mt-5">
            <div class="card gap-3">
                <form action="{{ route('roles.update', $role->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="max-w-7xl w-full p-10 rounded-xl shadow-lg z-10 bg-white dark:bg-gray-800">
                        <div class="grid gap-8">

                            <div class="w-full flex flex-col mb-3 pb-3">
                                <label class="font-semibold text-gray-800 dark:text-white py-2">Role Name*</label>
                                <input placeholder="Enter role name"
                                    class="appearance-none block w-full border border-gray-lighter rounded-lg h-10 px-4 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 shadow"
                                    type="text" name="name" id="name" value="{{ old('name', $role->name) }}">

                                <span class="text-red-500">{{ $errors->first('name') }}</span>
                            </div>

                            <div class="w-full flex flex-col mb-3 pb-3">
                                <label class="font-semibold text-gray-800 dark:text-white py-2">Permissions</label>
                                @foreach (config('CustomPermission') as $group => $permissions)
                                    <div class="mb-4">
                                        <h3 class="text-md font-bold text-gray-800 dark:text-white capitalize mb-2">
                                            {{ $group }}</h3>
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                            @foreach ($permissions as $permission)
                                                <label class="inline-flex items-center">
                                                    <input type="checkbox" name="permissions[]"
                                                        value="{{ $permission }}"
                                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                                                        {{ (is_array(old('permissions')) && in_array($permission, old('permissions'))) || $role->hasPermissionTo($permission) ? 'checked' : '' }}>
                                                    <span
                                                        class="ml-2 text-gray-800 dark:text-gray-200">{{ $permission }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-5 text-right md:space-x-3 md:block flex justify-end mt-3 gap-3">
                                <button type="submit"
                                    class="mb-2 md:mb-0 px-5 py-2 text-sm shadow-sm font-medium tracking-wider border text-white bg-blue-500 rounded-full hover:shadow-lg hover:bg-blue-600">Update</button>
                                <a href="{{ route('roles.index') }}"
                                    class="mb-2 md:mb-0 px-5 py-2 text-sm shadow-sm font-medium tracking-wider border text-gray-700 bg-gray-200 dark:bg-gray-600 dark:text-gray-200 rounded-full hover:shadow-lg hover:bg-gray-300 dark:hover:bg-gray-500 inline-block text-center">
                                    Cancel </a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </x-slot>
</x-app-layout>
