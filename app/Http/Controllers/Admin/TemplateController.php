<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = Template::query()->latest()->paginate(12);
        return view('admin.templates.index', compact('templates'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => ['required','string','max:50','regex:/^[a-z0-9\-]+$/i','unique:templates,key'],
            'name' => ['required','string','max:100'],
            'category' => ['nullable','string','max:100'],
            'preview_url' => ['nullable','url'],
            'is_active' => ['sometimes','boolean'],
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? true);

        Template::create($data);

        return back()->with('success', 'Template dibuat.');
    }
}
