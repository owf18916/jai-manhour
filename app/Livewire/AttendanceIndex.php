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
use Illuminate\Support\Facades\Log;

class AttendanceIndex extends Component
{
    use WithFileUploads;
    use Swalable;

    public AttendanceForm $form;

    public function save()
    {
        try {
            // Debug: cek file object
            Log::info('File Upload Attempt', [
                'file_exists' => $this->form->file !== null,
                'file_valid' => $this->form->file ? $this->form->file->isValid() : false,
                'mime_type' => $this->form->file ? $this->form->file->getMimeType() : null,
                'original_name' => $this->form->file ? $this->form->file->getClientOriginalName() : null,
                'size' => $this->form->file ? $this->form->file->getSize() : null,
            ]);
            
            // Validasi manual dengan error catch
            $this->form->validate();
            
            $uploadedData = $this->form->upload();

            $fileName = 'attendace-hour'.microtime(true).'.csv';
            $this->flashSuccess('Data sedang diproses, silahkan cek tabel progress.');

            Bus::batch([
                new \App\Jobs\CalculateWorkingHour($uploadedData, $fileName)
            ])->before(function (Batch $batch) use($fileName) {
                dispatch(new \App\Jobs\DatabaseInsertionForUserJob($batch->toArray(), $fileName));
            })->name('Working Hour Calculation - '.\Carbon\Carbon::now()->format('d-m-Y'))
            ->dispatch();
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Log error validasi
            Log::error('Validation Failed', [
                'errors' => $e->errors(),
                'file_info' => $this->form->file ? [
                    'mime' => $this->form->file->getMimeType(),
                    'extension' => $this->form->file->getClientOriginalExtension(),
                    'size' => $this->form->file->getSize(),
                ] : 'No file'
            ]);
            
            // Re-throw agar error muncul di UI
            throw $e;
            
        } catch (\Exception $e) {
            Log::error('Upload Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $this->flashError('Error: ' . $e->getMessage());
        }
    }

    #[On('download-button-clicked')]
    public function download($fileName)
    {
        $fullPath = storage_path('app/public/' . $fileName);

        if (!file_exists($fullPath)) {
            abort(404);
        }

        $this->dispatch('download-completed');

        return response()->download($fullPath);
    }

    #[Title('COCOS Attendance')]
    public function render()
    {
        return view('livewire.attendance-index');
    }
}