<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required',
        ]);

        $imageData = $request->input('image');

        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
            $data = substr($imageData, strpos($imageData, ',') + 1);
            $data = base64_decode($data);
            $ext = $type[1];
            $filename = 'photos/'.Str::random(20).'.'.$ext;
            Storage::put('public/'.$filename, $data);
            $path = 'storage/'.$filename;
        } else {
            $file = $request->file('image');
            $filename = $file->store('public/photos');
            $path = Storage::url($filename);
        }

        return response()->json(['success' => true, 'path' => $path]);
    }
}
