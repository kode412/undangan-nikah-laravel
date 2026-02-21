<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $packages = Package::all();
        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'active_days' => 'required|integer|min:1',
            'invitation_quota' => 'required|integer|min:1',
            'features' => 'nullable|array',
        ]);

        Package::create($data);

        return back()->with('success', 'Paket berhasil ditambahkan.');
    }

    public function update(Request $request, Package $package)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'active_days' => 'required|integer|min:1',
            'invitation_quota' => 'required|integer|min:1',
            'features' => 'nullable|array',
        ]);

        $package->update($data);

        return back()->with('success', 'Paket berhasil diperbarui.');
    }
}
