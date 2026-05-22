<?php

namespace App\Jobs;

use Carbon\Carbon;
use App\Models\Sale;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessSalesData implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public $header, public $data) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $bulkData = [];

        foreach ($this->data as $d) {
            $row = array_combine($this->header, str_getcsv($d,','));
            $row['created_at'] = Carbon::now();

            array_push($bulkData, $row);
        }

        Sale::insert($bulkData);
    }
}
