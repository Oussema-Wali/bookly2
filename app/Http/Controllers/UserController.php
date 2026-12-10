<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        abort_if($user->role !== 'CUSTOMER', 403);

        abort_if($user->appointments()->exists(), 422,
            'This user has appointments.');

        $user->delete();

        return redirect()->route('users.index');
    }
}