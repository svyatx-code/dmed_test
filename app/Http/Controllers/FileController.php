<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiFileStoreRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class FileController extends Controller
{
    public function store(ApiFileStoreRequest $request): JsonResponse
    {
        $request->validated();

        $user = $request->user();
        $file = $request->file('file');
        $hash = hash_file('sha256', $file->getPathname());
        abort_if($hash == false, 500, 'Ошибка сохранения файла.');
        $hash .= sha1($file->getClientOriginalName());

        $path = "users/{$user->id}/{$hash}.{$file->extension()}";
        if ($exist = $user->files()->where('hash', $hash)->first()){
            return response()->json($exist, 409);
        }

        $disk = Storage::disk('local');
        $disk->putFileAs(dirname($path), $file, basename($path));
        try {
            $record = $user->files()->create([
                'path'          => $path,
                'hash'          => $hash,
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getMimeType(),
                'size'          => $file->getSize(),
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);
            abort(500, 'Ошибка сохранения файла.');
        }

        return response()->json($record, 201);
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($request->user()->files()->get());
    }

    public function show(Request $request, int $id)
    {
        $file = $request->user()->files()->findOrFail($id);
        return Storage::disk('local')->response($file->path, $file->original_name, ['Content-Type' => $file->mime_type]);
    }

    public function destroy(Request $request, int $id)
    {
        $file = $request->user()->files()->findOrFail($id);
        Storage::disk('local')->delete($file->path);
        $file->delete();
        return response()->noContent();
    }
}
