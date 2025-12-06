<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-[#0B6623] leading-tight">
            {{ __('Account Settings') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-10">

            {{-- Change Password --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Change Password</h3>
                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700">Current Password</label>
                        <input id="current_password" name="current_password" type="password" required
                               class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                        @error('current_password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                        <input id="password" name="password" type="password" required
                               class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                        @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-[#0B6623] hover:bg-[#095117] font-semibold shadow-md transition">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

            {{-- Manage 2FA --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Manage 2FA</h3>
                <form method="POST" action="{{ route('settings.2fa') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="2fa_status" class="block text-sm font-medium text-gray-700">Enable Two-Factor Authentication</label>
                        <input type="checkbox" id="2fa_status" name="2fa_status" {{ auth()->user()->two_factor_enabled ? 'checked' : '' }}
                               class="mt-2 rounded border-gray-300 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-[#0B6623] hover:bg-[#095117] font-semibold shadow-md transition">
                            Save
                        </button>
                    </div>
                </form>
            </div>

            {{-- Notification Preferences --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Notification Preferences</h3>
                <form method="POST" action="{{ route('settings.notifications') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email_notifications" class="block text-sm font-medium text-gray-700">Email Notifications</label>
                        <input type="checkbox" id="email_notifications" name="email_notifications" {{ auth()->user()->email_notifications ? 'checked' : '' }}
                               class="mt-2 rounded border-gray-300 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                    </div>
                    <div>
                        <label for="sms_notifications" class="block text-sm font-medium text-gray-700">SMS Notifications</label>
                        <input type="checkbox" id="sms_notifications" name="sms_notifications" {{ auth()->user()->sms_notifications ? 'checked' : '' }}
                               class="mt-2 rounded border-gray-300 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-[#0B6623] hover:bg-[#095117] font-semibold shadow-md transition">
                            Save
                        </button>
                    </div>
                </form>
            </div>

            {{-- Privacy Controls --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Privacy Controls</h3>
                <form method="POST" action="{{ route('settings.privacy') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="profile_visibility" class="block text-sm font-medium text-gray-700">Profile Visibility</label>
                        <select id="profile_visibility" name="profile_visibility"
                                class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                            <option value="public" {{ auth()->user()->profile_visibility === 'public' ? 'selected' : '' }}>Public</option>
                            <option value="private" {{ auth()->user()->profile_visibility === 'private' ? 'selected' : '' }}>Private</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-[#0B6623] hover:bg-[#095117] font-semibold shadow-md transition">
                            Save
                        </button>
                    </div>
                </form>
            </div>

            {{-- Theme --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Theme</h3>
                <form method="POST" action="{{ route('settings.theme') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label for="theme" class="block text-sm font-medium text-gray-700">Select Theme</label>
                        <select id="theme" name="theme"
                                class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                            <option value="light" {{ auth()->user()->theme === 'light' ? 'selected' : '' }}>Light</option>
                            <option value="dark" {{ auth()->user()->theme === 'dark' ? 'selected' : '' }}>Dark</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-[#0B6623] hover:bg-[#095117] font-semibold shadow-md transition">
                            Save
                        </button>
                    </div>
                </form>
            </div>

            {{-- Security Settings --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Security Settings</h3>
                <form method="POST" action="{{ route('settings.security') }}" class="space-y-6">
                    @csrf

                    {{-- Login Alerts --}}
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="login_alerts" class="form-checkbox text-[#0B6623]"
                                {{ auth()->user()->login_alerts ? 'checked' : '' }}>
                            <span class="ml-2 text-gray-700">Notify me on new device logins</span>
                        </label>
                    </div>

                    {{-- Trusted Devices (example static list) --}}
                    <div>
                        <h4 class="font-semibold mb-2">Trusted Devices</h4>
                        <ul class="list-disc list-inside text-gray-700">
                            @foreach($trustedDevices ?? [] as $device)
                                <li>{{ $device->name }} – Last login: {{ $device->last_login }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-[#0B6623] hover:bg-[#095117] font-semibold shadow-md transition">
                            Save Security
                        </button>
                    </div>
                </form>
            </div>

            {{-- Activity Logs --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Activity Logs</h3>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP / Device</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($activities ?? [] as $activity)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $activity->created_at }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $activity->description }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $activity->ip_address }} / {{ $activity->device }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Delete Account --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-red-600 border-b pb-2">Delete Account</h3>
                <form method="POST" action="{{ route('settings.deleteAccount') }}" onsubmit="return confirmDeletion();">
                    @csrf
                    @method('DELETE')
                    <p class="text-gray-700 mb-4">Deleting your account is permanent and cannot be undone. All your data will be removed.</p>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-red-600 hover:bg-red-700 font-semibold shadow-md transition">
                            Delete Account
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    {{-- Double confirmation JS --}}
    <script>
        function confirmDeletion() {
            const first = confirm("Are you sure you want to delete your account? This action cannot be undone.");
            if (!first) return false;

            const second = confirm("This is your LAST chance to cancel. Do you really want to delete your account?");
            return second;
        }
    </script>
</x-app-layout>
