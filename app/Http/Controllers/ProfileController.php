<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user()
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'avatar' => ['nullable', 'image', 'max:1024'], // 1MB Max
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {
             // Delete old avatar if exists (optional logic, skipping for simplicity or better to do it)
             if ($user->avatar && $user->avatar !== 'avatar-1.jpg') {
                 // Storage::delete($user->avatar); // Assuming avatars are stored in public disk?
                 // The existing code uses URL::asset('images/' . Auth::user()->avatar), which implies they are in public/images
                 // For now, let's just stick to the request handling.
                 // If we use standard laravel storage we should link storage.
                 // But the current topbar uses 'images/'.

                 // Let's store in public/images for consistency with existing code
                 $imageName = time().'.'.$request->avatar->extension();
                 $request->avatar->move(public_path('images'), $imageName);
                 $user->avatar = $imageName;
             } else {
                 $imageName = time().'.'.$request->avatar->extension();
                 $request->avatar->move(public_path('images'), $imageName);
                 $user->avatar = $imageName;
             }
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }
}
