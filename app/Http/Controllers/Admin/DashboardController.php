<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $invitationCount = Invitation::where('user_id', $user->id)->count();
        $package = $user->package;
        
        return view('admin.dashboard', compact('user', 'invitationCount', 'package'));
    }

    public function invitations(Request $request)
    {
        $q = $request->string('q');

        $items = Invitation::query()
            ->where('user_id', Auth::id())
            ->when($q->isNotEmpty(), fn($qq) => $qq->where('title', 'like', '%'.$q.'%')
                                              ->orWhere('slug','like','%'.$q.'%'))
            ->latest()
            ->paginate(10);

        return view('admin.invitations.index', compact('items', 'q'));
    }
}
