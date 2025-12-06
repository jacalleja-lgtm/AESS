<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('admin.login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Admin Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ml-3">{{ __('Log in') }}</x-primary-button>
        </div>
    </form>

    <!-- Link to Main User Login -->
    <div class="mt-6 text-center text-sm text-gray-600">
        {{ __('Not an admin?') }}
        <a href="{{ route('login') }}" class="ml-1 underline text-indigo-600 hover:text-indigo-900">
            {{ __('Go to User Login') }}
        </a>
    </div>
</x-guest-layout>
