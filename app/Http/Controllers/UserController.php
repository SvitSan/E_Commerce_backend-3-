<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->withCount('orders')->latest();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();

            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->paginate(10)->withQueryString();
        $stats = [
            'total_users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'recent_users' => User::where('created_at', '>=', now()->subDays(30))->count(),
        ];

        return view('user', compact('users', 'stats'));
    }

    public function show($id)
    {
        $user = User::withCount(['orders', 'cartItems', 'wishlists', 'reviews'])->findOrFail($id);

        return view('user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'nullable|string|in:admin,customer',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'profile_image_url' => 'nullable|url|max:255',
        ]);

        $profileImage = $user->profile_image;
        
        if ($request->hasFile('profile_image')) {
            if ($user->profile_image && !filter_var($user->profile_image, FILTER_VALIDATE_URL) && Storage::disk('public')->exists($user->profile_image)) {
                Storage::disk('public')->delete($user->profile_image);
            }
            $profileImage = $request->file('profile_image')->store('profiles', 'public');
        } elseif (!empty($validated['profile_image_url'])) {
            $profileImage = $validated['profile_image_url'];
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'] ?? 'customer',
            'profile_image' => $profileImage,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent self-deletion
        if ($user->getKey() === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Cannot delete yourself!');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }

    public function getUserNameEmail($username, $email)
    {
        return 'Your username is :' . $username . 'and email is:' . $email;
    }
}
