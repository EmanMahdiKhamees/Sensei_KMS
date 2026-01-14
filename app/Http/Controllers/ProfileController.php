<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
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

        // تعبئة البيانات الأساسية (name, email ...)
        $user->fill($request->validated());

        // لو تغيّر الإيميل → نخلي التحقّق يرجع null
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // ✅ التحقق من الصورة (حقول إضافية فوق الـ ProfileUpdateRequest)
        $request->validate([
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp'],
        ]);

        if ($request->hasFile('avatar')) {
            // حذف الصورة القديمة لو موجودة
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_path = $path;
        }

        $user->save();

        // لو حابة تبقي رسالة status في السيشن ما في مشكلة
        $request->session()->flash('status', 'profile-updated');

        // ✅ نرجعه للـ Home بدلاً من نفس الصفحة
        return redirect()->route('home');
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

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
