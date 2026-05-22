<?php

namespace App\Livewire\Sales;

use App\Traits\Swalable;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class Index extends Component
{
    use WithFileUploads;
    use Swalable;

    #[Validate('required|mimes:csv|file')]
    public $file;

    public function save()
    {
        $data = file($this->file->getRealPath());
        $header = explode(',',trim(str_replace(' ','',array_shift($data))));
        $chunkedData = array_chunk($data, 1000);

        $jobs = [];
        foreach ($chunkedData as $chunk) {
            $jobs[] = new \App\Jobs\ProcessSalesData($header, $chunk);
        }

        $batch = Bus::batch($jobs)
            ->then(function (Batch $batch) {
                info($batch->finished());
            })
            ->name('ImportSales')
            ->dispatch();

        info($batch->id);

        $this->flashInfo('Proses upload sedang berjalan, silahkan tunggu. Progres bisa dipantau di halaman "Tugas"');
    }

    public function render()
    {
        return view('livewire.sales.index');
    }
}
