<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'kelas_jabatan' => $validated['kelas_jabatan'] ?? $user->kelas_jabatan,
            'no_hp' => $validated['no_hp'] ?? $user->no_hp,
        ]);

        // Hapus foto profil jika pengguna memilih hapus foto
        if ($request->boolean('hapus_avatar')) {
            if ($user->hasLocalAvatar() && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = null;
        }

        // Unggah foto profil baru dari galeri
        if ($request->hasFile('avatar')) {
            if ($user->hasLocalAvatar() && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Guard: Jangan izinkan Administrator terakhir menghapus akunnya sendiri
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return Redirect::route('profile.edit')
                ->with('error', 'Akun Administrator terakhir tidak dapat dihapus demi menjaga akses pengelolaan sistem.');
        }

        if ($user->hasLocalAvatar() && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
