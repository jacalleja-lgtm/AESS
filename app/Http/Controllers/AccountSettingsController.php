<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountSettingsController extends Controller
{
    /**
     * Update Two-Factor Authentication
     */
    public function updateTwoFactor(Request $request)
    {
        $request->validate([
            '2fa_status' => 'nullable|boolean',
        ]);

        if (!Auth::check()) {
            return back()->withErrors(['error' => 'User not authenticated.']);
        }

        $user = Auth::user();
        $user->two_factor_enabled = $request->has('2fa_status');
        $user->save();

        return back()->with('success', 'Two-Factor Authentication settings updated.');
    }

    /**
     * Update Notification Preferences
     */
    public function updateNotifications(Request $request)
    {
        $request->validate([
            'email_notifications' => 'nullable|boolean',
            'sms_notifications' => 'nullable|boolean',
        ]);

        if (!Auth::check()) {
            return back()->withErrors(['error' => 'User not authenticated.']);
        }

        $user = Auth::user();
        $user->email_notifications = $request->has('email_notifications');
        $user->sms_notifications = $request->has('sms_notifications');
        $user->save();

        return back()->with('success', 'Notification preferences updated.');
    }

    /**
     * Update Privacy Settings
     */
    public function updatePrivacy(Request $request)
    {
        $request->validate([
            'profile_visibility' => 'required|in:public,private',
        ]);

        // Ensure the user is authenticated before accessing their data
        if (!Auth::check()) {
            return back()->withErrors(['error' => 'User not authenticated.']);
        }

        $user = Auth::user(); // Retrieve the authenticated user
        if (!$user) {
            return back()->withErrors(['error' => 'Unable to retrieve user.']);
        }

        $user->profile_visibility = $request->input('profile_visibility');
        $user->save();

        return back()->with('success', 'Privacy settings updated.');
    }

    /**
     * Update Preferences (generic key/value)
     */
    public function updatePreferences(Request $request)
    {
        $request->validate([
            'preference_key' => 'required|string',
            'preference_value' => 'required',
        ]);

        // Ensure the user is authenticated before accessing their data
        if (!Auth::check()) {
            return back()->withErrors(['error' => 'User not authenticated.']);
        }

        $user = Auth::user(); // Retrieve the authenticated user
        if (!$user) {
            return back()->withErrors(['error' => 'Unable to retrieve user.']);
        }

        $preferences = $user->preferences ?? [];
        $preferences[$request->preference_key] = $request->preference_value;
        $user->preferences = $preferences;
        $user->save();

        return back()->with('success', 'Preferences updated successfully.');
    }

    /**
     * Update Security Settings
     */
    public function updateSecurity(Request $request)
    {
        $request->validate([
            'login_alerts' => 'nullable|boolean',
            // Add additional security-related fields here
        ]);

        if (!Auth::check()) {
            return back()->withErrors(['error' => 'User not authenticated.']);
        }

        $user = Auth::user();
        $user->login_alerts = $request->has('login_alerts');
        // Update other security fields here as needed
        $user->save();

        return back()->with('success', 'Security settings updated.');
    }

    /**
     * Update Theme
     */
    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:light,dark',
        ]);

        if (!Auth::check()) {
            return back()->withErrors(['error' => 'User not authenticated.']);
        }

        $user = Auth::user();
        $user->theme = $request->input('theme');
        $user->save();

        return back()->with('success', 'Theme updated successfully.');
    }

    /**
     * Account Settings
     */
    public function accountSettings()
    {
        $trustedDevices = Auth::user()->trustedDevices; // Replace with actual logic to fetch trusted devices
        $activities = Auth::user()->activities; // Replace with actual logic to fetch activities

        return view('settings.account', compact('trustedDevices', 'activities'));
    }

    /**
     * Delete Account
     */
    public function deleteAccount(Request $request)
    {
        if (!Auth::check()) {
            return back()->withErrors(['error' => 'User not authenticated.']);
        }

        $user = Auth::user();

        // Detach or delete related records to avoid foreign key constraint violations
        $user->auditLogs()->delete(); // Assuming a relationship exists

        // Perform account deletion logic
        $user->delete();

        // Optionally, log the user out after deletion
        Auth::logout();

        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }
}
