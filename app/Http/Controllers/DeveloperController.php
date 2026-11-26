<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Models\Setting;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/** Things only the developer may do: edit other people's accounts and the protected site settings. */
class DeveloperController extends Controller
{
    public function editAccount(User $user)
    {
        abort_if($user->role === 'developer', 403);

        return view('superadmin.edit-account', ['account' => $user]);
    }

    public function updateAccount(Request $request, User $user)
    {
        abort_if($user->role === 'developer', 403);

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $old = $user->only(['name', 'email']);
        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        $new = $user->only(['name', 'email']);
        AuditService::log('updated', $user, [
            'old' => $old,
            'new' => $new + (empty($data['password']) ? [] : ['password' => 'changed']),
        ]);

        return redirect()->route('developer.dashboard')->with('success', 'Account updated.');
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'map' => 'nullable|url|max:1000',
            'old_site_label' => 'nullable|string|max:60',
            'old_site_url' => 'nullable|url|max:300',
        ]);

        $landing = LandingPage::first();
        if (array_key_exists('map', $data) || $request->has('map')) {
            if (! $landing) {
                return back()->with('error', 'Save the Home page content first (Admin > Home page), then add the map link.');
            }
            $landing->update(['map' => $data['map'] ?? null]);
            AuditService::log('updated', $landing, ['new' => ['map' => $data['map'] ?? null]]);
        }

        foreach (['old_site_label', 'old_site_url'] as $key) {
            $setting = Setting::put($key, $data[$key] ?? null);
            AuditService::log('updated', $setting, ['new' => [$key => $data[$key] ?? null]]);
        }

        return back()->with('success', 'Settings saved.');
    }
}
