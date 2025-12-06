<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-[#0B6623] leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-10">

            {{-- Update Profile Information --}}
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-200 hover:shadow-xl transition">
                <h3 class="text-2xl font-bold mb-6 text-[#0B6623] border-b pb-2">Update Profile Information</h3>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                    @csrf
                    @method('PATCH')

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required autofocus
                               class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                        @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required
                               class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                        @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Contact Number --}}
                    <div>
                        <label for="contact_number" class="block text-sm font-medium text-gray-700">Contact Number</label>
                        <input id="contact_number" name="contact_number" type="text" value="{{ old('contact_number', auth()->user()->contact_number) }}"
                               class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                        @error('contact_number')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                        <input id="address" name="address" type="text" value="{{ old('address', auth()->user()->address) }}"
                               class="mt-2 block w-full rounded-lg border border-gray-300 shadow-sm px-4 py-2 focus:ring-2 focus:ring-[#0B6623] focus:border-[#0B6623]">
                        @error('address')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                        <input id="role" name="role" type="text" value="{{ auth()->user()->role }}" readonly
                               class="mt-2 block w-full rounded-lg border border-gray-300 bg-gray-100 shadow-sm px-4 py-2 focus:ring-0 focus:border-gray-300 cursor-not-allowed">
                    </div>

                    {{-- Save Button --}}
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="px-6 py-2 rounded-lg text-white bg-[#0B6623] hover:bg-[#095117] font-semibold shadow-md transition">
                            Save
                        </button>
                        @if(session('status') === 'profile-updated')
                            <span class="ml-4 text-sm text-gray-600" x-data="{ show: true }" x-show="show" x-transition
                                  x-init="setTimeout(() => show = false, 2000)">Profile updated.</span>
                        @endif
                    </div>
                </form>
            </div>

        </div>
    </div>

</x-app-layout>
