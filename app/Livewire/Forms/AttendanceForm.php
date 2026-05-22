<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Log;

class AttendanceForm extends Form
{
    #[Validate('required|file|mimes:csv,txt|max:10240')] // 10MB max
    public $file;

    protected $data = [];

    public function upload()
    {
        // Log file info untuk debug
        if ($this->file) {
            Log::info('File Upload Debug', [
                'original_name' => $this->file->getClientOriginalName(),
                'mime_type' => $this->file->getMimeType(),
                'extension' => $this->file->getClientOriginalExtension(),
                'size' => $this->file->getSize(),
                'is_valid' => $this->file->isValid(),
                'error' => $this->file->getError(),
            ]);
        }

        // Validasi manual untuk debug
        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Failed', ['errors' => $e->errors()]);
            throw $e;
        }
        
        $data = file($this->file->getRealPath());
        
        $header = explode(',', trim(strtolower(str_replace(' ', '', array_shift($data)))));
        
        foreach ($data as $d) {
            $row = array_combine($header, str_getcsv($d, ','));
            
            foreach ($row as $key => $value) {
                $row[$key] = str_replace('?', '', trim(mb_convert_encoding($value, 'UTF-8', 'UTF-8')));
            }
            array_push($this->data, $row);
        }

        return $this->data;
    }
}