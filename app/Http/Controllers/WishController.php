<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Wish;
use Illuminate\Http\Request;

class WishController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $invitation = Invitation::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'attendance' => ['nullable','in:HADIR,TIDAK_HADIR'],
            'pax' => ['nullable','integer','min:1','max:5'],
            'message' => ['required','string','min:2','max:1000'],
        ]);

        $data['invitation_id'] = $invitation->id;

        Wish::create($data);

        return back()->with('success', 'Terima kasih! Ucapan/RSVP terkirim.');
    }
}
