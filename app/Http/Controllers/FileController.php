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
        $path = $file->store("users/{$user->id}", 'local');
        abort_if($path === false, 500, 'Ошибка сохранения файла.');

        try {
            $record = $user->files()->create([
                'path'          => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getMimeType(),
                'size'          => $file->getSize(),
            ]);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($path);

            throw $exception;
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
