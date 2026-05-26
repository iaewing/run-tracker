<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
        ]);

        return response()->json([
            'status' => 'accepted',
            'message' => 'FIT file processing pipeline is pending implementation.',
        ], 202);
    }

    public function index()
    {
        return response()->json([]);
    }

    public function show(string $id)
    {
        return response()->json(['file_id' => $id], 501);
    }

    public function destroy(string $id)
    {
        return response()->json(['file_id' => $id], 501);
    }

    public function download(string $id)
    {
        return response()->json(['file_id' => $id], 501);
    }

    public function process(string $id)
    {
        return response()->json([
            'file_id' => $id,
            'status' => 'accepted',
        ], 202);
    }
}
