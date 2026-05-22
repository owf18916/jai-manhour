<?php

namespace App\Jobs;

use App\Models\Downloadable;
use App\Models\UserJob;
use Illuminate\Bus\Batch;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class DatabaseInsertionForUserJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public array $batch, public $fileName, public $note = null)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $userJob = new UserJob;
        $userJob->job_batches_id = $this->batch['id'];
        $userJob->started_at = $this->batch['createdAt'];
        $userJob->save();

        Downloadable::insert([
            'user_job_id' => $userJob->id,
            'file' => $this->fileName,
            'sequence' => 1
        ]);
    }
}
