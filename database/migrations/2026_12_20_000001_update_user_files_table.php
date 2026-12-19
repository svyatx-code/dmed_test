<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('user_files', function (Blueprint $table) {
            $table->string('hash', 120)->index('files_hash')->default('');
        });

        $disk = Storage::disk('local');
        DB::transaction(function () use ($disk): void {
            \App\Models\UserFile::where('hash', '')->eachById(function ($file) use ($disk): void {
                if (!$disk->path($file->path)) {
                    throw new RuntimeException("Не удалось прочитать файл ID {$file->id}");
                }
                $hash = hash_file('sha256', $disk->path($file->path)) . sha1($file->original_name);
                if (!\App\Models\UserFile::where('user_id', $file->user_id)->where('hash', $hash)->exists()) {
                    $file->hash = $hash;
                    $file->save();
                    return;
                }

                $path = $file->path;
                \App\Models\UserFile::where('id', $file->id)->delete();
                DB::afterCommit(function () use ($disk, $path): void {
                    if (!$disk->delete($path)) {
                        Log::error('Не удалось удалить дубликат файла', ['path' => $path]);
                    }
                });
            });
        });
    }

    public function down(): void
    {
        Schema::table('user_files', function (Blueprint $table) {
            $table->dropIndex('files_hash');
            $table->dropColumn('hash');
        });
    }
};
