<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use Illuminate\Http\Request;

class UploadController extends Controller
{   


    public function store(Request $request) {
        $request->validate([
            'file' => 'required|mimes::jpg,jpeg,png,pdf,doc,docx|max:2048'
        ]);

        // simpan file ke store
        $path = $request->file('file')->store('uploads', 'public');

        // simpan data file ke db
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
        ]);

        return back()->with('success', 'file berhasil diupload dan disimpan');
    }
}