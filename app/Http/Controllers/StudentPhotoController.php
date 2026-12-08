<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentPhotoController extends Controller
{
    public function show(Request $request, string $photo)
    {
        abort_unless($request->hasValidSignature(), 403);

        $record = DB::table('student_photos')->where('key', $photo)->first();
        abort_unless($record, 404);

        return response(base64_decode($record->contents, true), 200, [
            'Content-Type' => $record->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
