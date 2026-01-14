<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // public function login(Request $r)
    // {
    //     $user = User::where('email', $r->email)->first();

    //     if (!$user || !Hash::check($r->password, $user->password)) {
    //         return response()->json([
    //             'message' => 'Invalid credentials'
    //         ], 401);
    //     }

    //     if ($user->tokens()->count() === 0) {
    //         return response()->json([
    //             'message' => 'Access denied. No API token assigned.'
    //         ], 403);
    //     }

    //     return response()->json([
    //         'message' => 'Login successful',
    //         'user' => $user->name,
    //     ]);
    // }

    public function login(Request $r)
    {
        $r->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $r->email)->first();

        if (!$user || !Hash::check($r->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        // إنشاء توكن جديد
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->getRoleNames()->first(),
            ]
        ]);
    }

    public function logout(Request $request, $id)
    {
        $authUser = $request->user();

        // 🛑 لا يسمح إلا لنفسه أو admin
        if ($authUser->id != $id && !$authUser->hasRole('admin')) {
            return response()->json([
                'message' => 'Unauthorized access'
            ], 403);
        }

        // لو المستخدم يطلع نفسه → احذف التوكن الحالي فقط
        if ($authUser->id == $id) {
            /** @var PersonalAccessToken|null $token */
            $token = $authUser->currentAccessToken();

            if ($token) {
                $token->delete();
            }
        }

        // لو admin → يطلع المستخدم بالكامل (كل التوكنات)
        if ($authUser->hasRole('admin') && $authUser->id != $id) {
            $user = User::findOrFail($id);
            $user->tokens()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
    public function me(Request $request, $id)
    {
        $authUser = $request->user();

        if ($authUser->id != $id && !$authUser->hasRole('admin')) {
            return response()->json([
                'message' => 'Unauthorized access'
            ], 403);
        }

        $user = User::findOrFail($id);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar_url,
            'role' => $user->getRoleNames()->first(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        // ✅ التحقق (حقول اختيارية)
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'avatar' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp'],
        ]);

        // ✅ تحديث الاسم لو موجود
        if (array_key_exists('name', $validated)) {
            $user->name = $validated['name'];
        }

        // ✅ تحديث الإيميل لو موجود
        if (array_key_exists('email', $validated)) {
            $user->email = $validated['email'];

            // لو تغيّر الإيميل → إعادة التحقق
            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }
        }

        // ✅ تحديث الصورة لو موجودة
        if ($request->hasFile('avatar')) {

            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar_path = $path;
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => [
                'id'     => $user->id,
                'name'   => $user->name,
                'email'  => $user->email,
                'avatar' => $user->avatar_url,
                'role'   => $user->getRoleNames()->first(),
            ]
        ]);
    }
}
