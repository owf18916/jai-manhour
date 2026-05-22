<?php

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessWorkingHourDataToCsv implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public $data, public $fileName)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // $fp = fopen(storage_path('\app\public\\'.$this->fileName), 'w');
  
        // fputcsv($fp, ['NIK', 'NAMA', 'CCCODE', 'DATE', 'SHIFT', 'SCAN', 'STATUS', 'JOB', 'WORKING HOUR', 'OVERTIME HOUR']);

        // foreach ($this->data as $fields) {
        //     fputcsv($fp, $fields); 
        // } 
        
        // fclose($fp);

        $path = 'public/' . $this->fileName;

        // bikin temporary stream untuk nulis CSV
        $temp = fopen('php://temp', 'w+');

        fputcsv($temp, ['NIK', 'NAMA', 'CCCODE', 'DATE', 'SHIFT', 'SCAN', 'STATUS', 'JOB', 'WORKING HOUR', 'OVERTIME HOUR']);

        foreach ($this->data as $fields) {
            fputcsv($temp, $fields);
        }

        rewind($temp); // balik ke awal stream supaya bisa dibaca dari awal

        Storage::put($path, $temp); // Laravel akan handle stream-nya

        fclose($temp);
    }
}
