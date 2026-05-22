<?php

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessWorkingHour implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $data, public $fileName) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $workingHours = (new \App\Services\WorkingHoursCalculator($this->data))
            ->processWorkingHours();
        
        dispatch(new \App\Jobs\ProcessWorkingHourDataToCsv($workingHours, $this->fileName));
    }
}
