<x-admin-layout :title="'Admin Profile'">

    <div class="flex justify-center">
        <div class="w-full max-w-3xl">

            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-sm p-8 border border-gray-100">
                <h2 class="text-2xl font-semibold text-gray-900 mb-6">Update Profile</h2>
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block mb-1 font-medium text-gray-700">Name</label>
                        <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:outline-none"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:outline-none"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium text-gray-700">New Password</label>
                        <input type="password" name="password"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:outline-none"
                               placeholder="Leave blank to keep current password">
                    </div>

                    <div class="mb-6">
                        <label class="block mb-1 font-medium text-gray-700">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:outline-none">
                    </div>

                    <button type="submit"
                            class="w-full bg-[#0B6623] hover:bg-[#0A5A20] text-white py-3 rounded-xl font-semibold transition">
                        Update Profile
                    </button>
                </form>
            </div>

        </div>
    </div>

</x-admin-layout>
