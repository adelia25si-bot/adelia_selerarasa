<?php

namespace App\Http\Controllers;

use App\Models\Multipleuploads;
use Illuminate\Http\Request;

class MultipleuploadsController extends Controller
{
    public function index()
    {
        return view('multipleuploads');
    }

    public function store(Request $request)
    {
        $request->validate([
            'filename' => 'required',
            'filename.*' => 'mimes:doc,docx,pdf,jpg,jpeg,png|max:2000',
        ]);

        if ($request->hasfile('filename')) {
            foreach ($request->file('filename') as $file) {
                $name = microtime(true) . '_' . $file->getClientOriginalName();

                $file->move(public_path('images'), $name);

                Multipleuploads::create([
                    'filename' => $name,
                ]);
            }
        }

        return back()->with('success', 'Files uploaded successfully.');
    }
}
