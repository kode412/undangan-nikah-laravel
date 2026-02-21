<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;

class PublicInvitationController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $invitation = Invitation::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->with(['template', 'events', 'loveStories', 'wishes' => fn($q) => $q->latest()->limit(20)])
            ->firstOrFail();

        $guestName = $request->query('to');

        $templateKey = optional($invitation->template)->key ?? 'default';
        return view("templates.$templateKey.public", compact('invitation', 'guestName'));
    }
}
