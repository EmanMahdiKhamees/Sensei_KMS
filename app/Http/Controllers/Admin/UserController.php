<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = $request->q;

        $users = User::when($q, function ($query) use ($q) {
            $query->where('name', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%");
        })
            // ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->createToken('user-token')->plainTextToken;

        $user->assignRole($data['role']);

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('admin.User created successfully.'));
    }
    // public function store(UserRequest $request)
    // {
    //     $data = $request->validated();

    //     $user = User::create([
    //         'name' => $data['name'],
    //         'email' => $data['email'],
    //         'password' => Hash::make($data['password']),
    //     ]);

    //     $token = $user->createToken('user-token')->plainTextToken;

    //     $user->assignRole($data['role']);

    //     return redirect()
    //         ->route('admin.users.index')
    //         ->with('success', __('User created successfully. Token: ') . $token);
    // }


    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (!empty($data['password'])) {
            $user->update([
                'password' => Hash::make($data['password']),
            ]);
        }

        $user->syncRoles([$data['role']]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('admin.User updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // 1️⃣ لا تحذف نفسك
        if ($user->id === Auth::id()) {
            return back()->withErrors(__('admin.You cannot delete your own account.'));
        }

        // 2️⃣ لا تحذف admin إلا admin
        if ($user->hasRole('admin') && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', __('admin.User deleted successfully.'));
    }

    public function trash(Request $request)
    {
        $q = $request->q;

        $users = User::onlyTrashed()
            ->when($q, function ($query) use ($q) {
                $query->where('name', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%");
            })
            ->latest('deleted_at')
            ->paginate(20);

        return view('admin.users.trash', compact('users'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->withErrors(__('admin.You cannot restore your own account.'));
        }

        if ($user->hasRole('admin') && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $user->restore();
        return back()->with('success', __('admin.User restored.'));
    }

    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->withErrors(__('admin.You cannot delete your own account.'));
        }

        if ($user->hasRole('admin') && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $user->forceDelete();
        return back()->with('success', __('admin.User permanently deleted.'));
    }

    public function issueToken(User $user)
    {
        // حماية إضافية (اختياري)
        abort_unless(Auth::user()->hasRole('admin'), 403);

        // حذف التوكنات القديمة (اختياري)
        $user->tokens()->delete();

        $tokenName = $user->hasRole('admin')
            ? 'admin-token'
            : 'user-token';

        $token = $user->createToken($tokenName)->plainTextToken;

        // نرجع التوكن مرة واحدة فقط
        return back()->with([
            'generated_token' => $token,
            'token_user_id' => $user->id,
        ]);
    }
}
