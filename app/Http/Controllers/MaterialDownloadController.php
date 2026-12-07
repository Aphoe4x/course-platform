<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MaterialDownloadController extends Controller
{
    public function __invoke(Request $request, Material $material): StreamedResponse
    {
        $user = $request->user();
        $course = $material->course;

        abort_unless(
            $course->isPublished() || $user->id === $course->user_id || $user->isAdmin(),
            404
        );

        $canDownload = $user->id === $course->user_id
            || $user->isAdmin()
            || $course->enrolments()->where('user_id', $user->id)->exists();

        abort_unless($canDownload, 403, 'Enrol in the course to download this material.');

        abort_unless(Storage::disk('public')->exists($material->file_path), 404);

        $extension = $material->extension();

        return Storage::disk('public')->download(
            $material->file_path,
            Str::slug($material->title).($extension !== '' ? '.'.$extension : ''),
        );
    }
}
