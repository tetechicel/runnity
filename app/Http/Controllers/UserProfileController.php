<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('user.profile', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $validated = $request->validateWithBag('profile', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldPhotoPath = $user->profile_photo_path;
        $newPhotoPath = null;

        if ($request->hasFile('profile_photo')) {
            $newPhotoPath = $request->file('profile_photo')->store('profile-photos', 'public');

            if (!$newPhotoPath) {
                return back()
                    ->withErrors(['profile_photo' => 'The profile photo could not be saved.'], 'profile')
                    ->withInput($request->only('name', 'email'));
            }
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($newPhotoPath) {
            $user->profile_photo_path = $newPhotoPath;
        }

        $user->save();

        if ($newPhotoPath && $oldPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()->route('user.profile')->with('profile_success', 'Profile updated successfully.');
    }

    // TRAINING SCHEDULE
    public function trainingSchedules(): HasMany
    {
        return $this->hasMany(TrainingSchedule::class);
    }

    public function trainingCompletions()
    {
        return $this->hasManyThrough(
            TrainingCompletion::class,
            TrainingSchedule::class
        );
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('password', [
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', Password::min(8), 'confirmed', 'different:current_password'],
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'The current password is incorrect.',
            ], 'password');
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return redirect()->route('user.profile')->with('password_success', 'Password updated successfully.');
    }
}
