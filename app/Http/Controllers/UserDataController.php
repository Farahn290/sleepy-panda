<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserDataController extends Controller
{
    /**
     * Display user data listing
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $query->where('email', 'like', '%' . $request->search . '%');
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(10);

        // Statistics
        $totalUsers = User::count();
        $activeUsers = User::whereNull('deleted_at')->count();
        $deletedUsers = User::onlyTrashed()->count();

        return view('dashboard.users', compact('users', 'totalUsers', 'activeUsers', 'deletedUsers'));
    }

    /**
     * Show user details
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('dashboard.user-detail', compact('user'));
    }

    /**
     * Delete user (soft delete)
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }

    /**
     * Restore deleted user
     */
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('users.index')->with('success', 'User berhasil dipulihkan');
    }
}
