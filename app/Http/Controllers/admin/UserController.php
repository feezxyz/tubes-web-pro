<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.user', compact('users'));
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect()->route('admin.user')->with('success', 'User berhasil dihapus');
    }
}
