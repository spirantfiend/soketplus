<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = Admin::orderBy('id', 'asc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:super_admin,sub_admin,manager,fulfillment,support',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Admin::create($validated);

        return back()->with('success', "Staff user '{$validated['name']}' has been created successfully.");
    }

    public function update(Request $request, Admin $user)
    {
        $currentAdmin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:super_admin,sub_admin,manager,fulfillment,support',
            'is_active' => 'boolean',
        ]);

        // Guard: Prevent self-lockout or demoting oneself
        if ($currentAdmin->id === $user->id) {
            $validated['role'] = 'super_admin';
            $validated['is_active'] = true;
        } else {
            $validated['is_active'] = $request->has('is_active');
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return back()->with('success', "Staff user '{$user->name}' updated successfully.");
    }

    public function toggle(Admin $user)
    {
        $currentAdmin = Auth::guard('admin')->user();

        if ($currentAdmin->id === $user->id) {
            return back()->with('error', 'Security Violation: You cannot deactivate your own active session account.');
        }

        if ($user->id === 1) {
            return back()->with('error', 'The root administrator account cannot be deactivated.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $statusStr = $user->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Staff user '{$user->name}' has been {$statusStr}.");
    }

    public function destroy(Admin $user)
    {
        $currentAdmin = Auth::guard('admin')->user();

        if ($currentAdmin->id === $user->id) {
            return back()->with('error', 'Security Violation: You cannot delete your own account.');
        }

        if ($user->id === 1) {
            return back()->with('error', 'The root administrator account cannot be deleted.');
        }

        $userName = $user->name;
        $user->delete();

        return back()->with('success', "Staff user '{$userName}' has been deleted.");
    }
}
