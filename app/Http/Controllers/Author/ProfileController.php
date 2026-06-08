<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $profile = $user->profile ?? new UserProfile(['user_id' => $user->id]);

        return view('author.profile.index', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'institution' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'academic_role' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'biography' => 'nullable|string',
        ]);

        $user->update([
            'name' => $request->name,
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'institution' => $request->institution,
                'department' => $request->department,
                'academic_role' => $request->academic_role,
                'phone' => $request->phone,
                'biography' => $request->biography,
            ]
        );

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        return view('author.profile.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }
}
