<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">User Management</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400">Admin Only</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Employee List -->
            <div class="col-span-2 bg-white dark:bg-gray-800 shadow rounded-xl p-6">
                @if (session('success'))
                    <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between mb-4 items-center">
                    <h3 class="text-lg font-semibold dark:text-gray-200">Employee List</h3>
                    <div class="relative w-60">
                        <input type="text" placeholder="Search"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-indigo-300">
                        <span class="absolute right-3 top-2.5 text-gray-500 dark:text-gray-400">🔍</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="border-b dark:border-gray-700 text-left text-gray-600 dark:text-gray-300">
                                <th class="py-2 px-2">Name</th>
                                <th class="py-2 px-2">Email</th>
                                <th class="py-2 px-2">Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900">
                                    <td class="py-3 px-2 dark:text-gray-200">{{ $user->name }}</td>
                                    <td class="py-3 px-2 dark:text-gray-300">{{ $user->email }}</td>
                                    <td class="py-3 px-2 capitalize dark:text-gray-300">{{ $user->role }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 text-center text-gray-500 dark:text-gray-400">
                                        No users found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Controls -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 space-y-8">
                
                <!-- Add User -->
                <div>
                    <h3 class="text-lg font-semibold mb-3 dark:text-gray-200">Add HR Employee</h3>
                    <form method="POST" action="{{ route('admin.addUser') }}" class="space-y-3">
                        @csrf

                        <input type="text" name="name" placeholder="Full Name"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-indigo-300">

                        <input type="email" name="email" placeholder="Email Address"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-indigo-300">

                        <select name="role"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-indigo-300">
                            <option value="evaluator">Evaluator</option>
                            <option value="admin">Admin</option>
                        </select>

                        <!-- PASSWORD FIELD -->
                        <input type="password" name="password" placeholder="Temporary Password"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-indigo-300">

                        <input type="password" name="password_confirmation" placeholder="Confirm Password"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-indigo-300">

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">Add</button>
                    </form>
                </div>

                <!-- Remove User -->
                <div>
                    <h3 class="text-lg font-semibold mb-3 dark:text-gray-200">Remove HR Employee</h3>
                    <form method="POST" action="{{ route('admin.users.remove', ['id' => $user->id]) }}" class="space-y-3">
                        @csrf
                        @method('DELETE')
                        <select name="user_id"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-red-300">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg">Remove</button>
                    </form>
                </div>

                <!-- Assign Role -->
                <div>
                    <h3 class="text-lg font-semibold mb-3 dark:text-gray-200">Assign Role</h3>
                    <form method="POST" action="{{ route('admin.assignRole') }}" class="space-y-3">
                        @csrf
                        <select name="user_id"
                            class="w-full rounded-lg border-gray-300 dark:bg-gray-700 dark:text-gray-200 focus:ring focus:ring-green-300">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>

                        <div class="flex gap-4 items-center dark:text-gray-300">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="role" value="evaluator"> Evaluator
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="role" value="admin"> Admin
                            </label>
                        </div>

                        <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg">Assign</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
