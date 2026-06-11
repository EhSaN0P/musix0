<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{



    public function index()
    {
        return User::latest()->get();
    }

    public function store(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $user->update($request->only([
            'name',
            'email'
        ]));

        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'deleted'
        ]);
    }



    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|string',
        ]);

        $user = auth()->user();

        $user->update([
            'name' => $request->name,
            'bio' => $request->bio,
            'avatar' => $request->avatar,
        ]);

        $user = $user->fresh();

        if ($user->avatar && !str_starts_with($user->avatar, 'http')) {
            $user->avatar = asset('storage/' . ltrim($user->avatar, '/'));
        }

        return response()->json($user);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->currentPassword, auth()->user()->password)) {
            return response()->json(['message' => 'Wrong password'], 422);
        }

        auth()->user()->update(['password' => bcrypt($request->newPassword)]);

        return response()->json(['success' => true]);
    }
}
