<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;

class ToolsController extends Controller
{
    public function index()
    {
        return view('admin.tools.index');
    }

    private function storeImage($img): string
    {
        $name = 'tools/'.date('Ymd').'/'.Str::random(20).'.jpg';
        $path = storage_path('app/public/'.$name);
        @mkdir(dirname($path), 0777, true);
        $img->toJpeg(85)->save($path);
        return 'storage/'.$name;
    }

    public function compress(Request $request)
    {
        $request->validate(['image' => ['required','image','max:5120']]);

        $img = Image::read($request->file('image')->getRealPath());
        // Re-encode jpeg quality 70 for compression
        $url = $this->storeImage($img->toJpeg(70));

        return back()->with('result', $url)->with('success', 'Compress selesai.');
    }

    public function crop(Request $request)
    {
        $data = $request->validate([
            'image' => ['required','image','max:5120'],
            'width' => ['required','integer','min:50','max:3000'],
            'height' => ['required','integer','min:50','max:3000'],
        ]);

        $img = Image::read($request->file('image')->getRealPath());
        $img->cover($data['width'], $data['height']);

        $url = $this->storeImage($img);
        return back()->with('result', $url)->with('success', 'Crop selesai.');
    }

    public function rotate(Request $request)
    {
        $data = $request->validate([
            'image' => ['required','image','max:5120'],
            'deg' => ['required','integer','in:-90,90,180'],
        ]);

        $img = Image::read($request->file('image')->getRealPath());
        $img->rotate((int)$data['deg']);

        $url = $this->storeImage($img);
        return back()->with('result', $url)->with('success', 'Rotate selesai.');
    }
}
