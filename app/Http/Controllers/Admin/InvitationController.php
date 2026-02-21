<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = $request->string('q');

        $items = Invitation::query()
            ->where('user_id', auth()->id())
            ->when($q->isNotEmpty(), fn($qq) => $qq->where('title', 'like', '%'.$q.'%')
                                              ->orWhere('slug','like','%'.$q.'%'))
            ->latest()
            ->paginate(12);

        return view('admin.invitations.index', compact('items', 'q'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $templates = \App\Models\Template::where('is_active', true)->get();
        return view('admin.invitations.create', compact('templates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'template_id' => 'required|exists:templates,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:invitations,slug',
        ]);

        $invitation = Invitation::create([
            'user_id' => auth()->id(),
            'template_id' => $request->template_id,
            'title' => $request->title,
            'slug' => \Illuminate\Support\Str::slug($request->slug),
            'is_published' => false,
        ]);

        return redirect()->route('admin.invitations.edit', $invitation)
            ->with('success', 'Undangan berhasil dibuat. Silakan lengkapi detailnya.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invitation $invitation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invitation $invitation)
    {
        $invitation->load(['events', 'loveStories', 'template']);
        $templates = \App\Models\Template::where('is_active', true)->get();
        return view('admin.invitations.edit', compact('invitation', 'templates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invitation $invitation)
    {
        $request->validate([
            'is_published' => 'required|boolean',
            'mempelai_pria_nama' => 'nullable|string|max:255',
            'mempelai_pria_panggilan' => 'nullable|string|max:255',
            'mempelai_wanita_nama' => 'nullable|string|max:255',
            'mempelai_wanita_panggilan' => 'nullable|string|max:255',
        ]);

        $summaryCounts = $invitation->summary_counts ?? [];
        $summaryCounts['pria'] = [
            'nama' => $request->mempelai_pria_nama,
            'panggilan' => $request->mempelai_pria_panggilan,
            'ayah' => $request->mempelai_pria_ayah,
            'ibu' => $request->mempelai_pria_ibu,
        ];
        $summaryCounts['wanita'] = [
            'nama' => $request->mempelai_wanita_nama,
            'panggilan' => $request->mempelai_wanita_panggilan,
            'ayah' => $request->mempelai_wanita_ayah,
            'ibu' => $request->mempelai_wanita_ibu,
        ];

        $invitation->update([
            'is_published' => $request->is_published,
            'summary_counts' => $summaryCounts,
        ]);

        return back()->with('success', 'Data undangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invitation $invitation)
    {
        $invitation->delete();
        return redirect()->route('admin.invitations')->with('success', 'Undangan berhasil dihapus.');
    }
}
