<?php

use App\Jobs\CompressImageJob;
use App\Models\UserFile;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function (): void {
    $batchName = 'images:compress';

    if (DB::table('job_batches')->where('name', $batchName)->whereNull('finished_at')->whereNull('cancelled_at')
        ->whereColumn('pending_jobs', '>', 'failed_jobs')->exists()) return;

    $jobs = UserFile::where('mime_type', '!=', 'image/webp')
        ->pluck('id')
        ->map(fn(int $id) => new CompressImageJob($id))
        ->all();

    if ($jobs) {
        Bus::batch($jobs)->name($batchName)->allowFailures()->dispatch();
    }
})->name('images:compress')->everyMinute()->withoutOverlapping();
