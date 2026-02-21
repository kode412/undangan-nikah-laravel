<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Only allow admin role to access this
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $q = $request->string('q');

        $users = User::query()
            ->with('package')
            ->when($q->isNotEmpty(), function ($qq) use ($q) {
                $qq->where('name', 'like', '%'.$q.'%')
                  ->orWhere('email', 'like', '%'.$q.'%');
            })
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users', 'q'));
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun sendiri.']);
        }

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }
}
