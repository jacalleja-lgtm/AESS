<h1 class="text-2xl font-bold">Preferences</h1>
<p class="mt-4 text-gray-600">Manage your application preferences here.</p>

<form method="POST" action="{{ route('settings.preferences.update') }}" class="mt-6 space-y-4">
    @csrf

    <div>
        <label for="preference_key" class="block text-sm font-medium text-gray-700">Preference Key</label>
        <input type="text" id="preference_key" name="preference_key" required
               class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div>
        <label for="preference_value" class="block text-sm font-medium text-gray-700">Preference Value</label>
        <input type="text" id="preference_value" name="preference_value" required
               class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <button type="submit"
            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        Save Preferences
    </button>
</form>