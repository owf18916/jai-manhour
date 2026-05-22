<?php

namespace App\Livewire;

use Livewire\Component;
use App\Traits\Swalable;
use Illuminate\Bus\Batch;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Illuminate\Support\Facades\Bus;
use App\Livewire\Forms\AttendanceForm;
use Illuminate\Support\Facades\Storage;

class ManhourIndex extends Component
{
    use WithFileUploads;
    use Swalable;

    public AttendanceForm $form;

    public function save()
    {
        $this->validate();
        
        $uploadedData = $this->form->upload();

        $fileName = 'attendace-hour'.microtime(true).'.csv';
        $this->flashSuccess('Data sedang diproses, silahkan cek tabel progress.');

        Bus::batch([
            // new \App\Jobs\CalculateWorkingHour($uploadedData, $fileName)
            new \App\Jobs\ProcessWorkingHour($uploadedData, $fileName)
        ])->before(function (Batch $batch) use($fileName) {
            dispatch(new \App\Jobs\DatabaseInsertionForUserJob($batch->toArray(), $fileName));
        })->name('Working Hour Calculation - '.\Carbon\Carbon::now()->format('d-m-Y'))
        ->dispatch();
    }

    #[On('download-button-clicked')]
    public function download($fileName)
    {
        // $fullPath = 'C:\laragon\www\jai-manhour\public\storage\\'.$fileName;
        $fullPath = Storage::disk('public')->exists($fileName);

        if (!file_exists($fullPath)) {
            abort(404);
        }

        $this->dispatch('download-completed');

        return response()->download($fullPath);
    }

    #[Title('COCOS Attendance')]
    public function render()
    {
        return view('livewire.manhour-index');
    }
}
