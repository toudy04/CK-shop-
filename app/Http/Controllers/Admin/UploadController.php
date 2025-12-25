<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '-' . $file->getClientOriginalName();
            $file->storeAs('images', $fileName,'public'); 
            $url = '/storage/images/' . $fileName;

            return response()->json([
                'success' => true,
                'path' => $url
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No file uploaded'
            ]);
        }
    }



// Upload nhiều file 
 public function uploadMultiple(Request $request)
    {
        if ($request->hasFile('files')) {
            $paths = [];

            foreach ($request->file('files') as $file) {
                $fileName = time() . '-' . $file->getClientOriginalName();
                $file->storeAs('images', $fileName, 'public');
                $paths[] = '/storage/images/' . $fileName;
            }

            return response()->json([
                'success' => true,
                'paths' => $paths
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'No files uploaded'
        ]);
    }
}