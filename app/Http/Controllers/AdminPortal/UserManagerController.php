<?php

namespace App\Http\Controllers\AdminPortal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserManagerController extends Controller
{
    public function registered()
    {
        try {
            $users = \App\Models\User::latest()->paginate(20);
            return view('admin.users.registered', compact('users'));
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to load users: ' . $e->getMessage());
        }
    }

    public function guest()
    {
        try {
            // Using a different model if it exists, otherwise just a placeholder
            return view('admin.placeholder');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
