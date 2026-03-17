<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function show(string $mediaId, string $conversion = 'original')
    {
        $media = Media::where('uuid', $mediaId)->firstOrFail();


        if($conversion === 'original') {
            $filePath = $media->getPath();
        } else {
            $filePath = $media->getPath($conversion);
        }
        if (!file_exists($filePath)) {
            abort(404, 'Archivo no encontrado');
        }

        $mimeType = $media->mime_type;

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'private, max-age=3600'
        ]);
    }

    public function download(string $mediaId)
        {
            $media = Media::where('uuid', $mediaId)->firstOrFail();

            
            $path = $media->getPath();

            if (!file_exists($path)) {
                abort(404, 'Imagen no encontrada');
            }

            return response()->download($path, $media->file_name);
        }
}
