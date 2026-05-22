<?php

namespace App\Jobs;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Collection;
use App\Services\CalculateSubMinutes;
use Illuminate\Bus\Batchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CalculateWorkingHour implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $abstain = [
        'CUTI',
        'SAKIT DENGAN SURAT DOKTER',
        'IJIN KHUSUS',
        'SAKIT',
        'SAKIT OPNAME',
        'IJIN',
        'TIDAK MASUK, BELUM ADA KONFIRMASI',
        'CUTI HAID',
        'DINAS LUAR',
        'TANPA KETERANGAN',
        'CUTI KELAHIRAN / KEGUGURAN',
        'CUTI LUAR TANGGUNGAN'
    ];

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
        $attendances = (new Collection($this->data))->groupBy(['nik','date','status']);

        foreach ($this->data as &$d) {
            $d['workingHour'] = 8;
            $totalScanByDate = $attendances[$d['nik']][$d['date']];
            $scanCount = count($totalScanByDate);
            $shift = array_column($totalScanByDate->toArray(),'shift');
            
            if ($d['status'] === 'OVERTIME IN') {
                $d['overtimeHour'] = 1.75;
                $d['workingHour'] = 0;
            } elseif (in_array($d['status'], $this->abstain)) {
                $d['workingHour'] = 8;
            } elseif ($scanCount === 2 && $d['status'] !== 'OVERTIME IN') {
                $status = array_keys($totalScanByDate->toArray());
                $abstains = array_intersect($status, $this->abstain);

                if(count($abstains) > 0 && in_array($d['status'], ['',' '])) {
                    $d['workingHour'] = 0;
                } elseif(count($status) === 1) {
                    $d['workingHour'] = 'CEK KEMBALI DATANYA !';
                } else {
                    $d['workingHour'] = 8;
                }

            } elseif ($scanCount > 2 && $scanCount <= 4) {
                if (!isset($attendances[$d['nik']][$d['date']]['ASSIST OUT'])) {
                    $d['workingHour'] = 'CEK KEMBALI DATANYA !';
                } else {
                    $assistOut = Carbon::parse($attendances[$d['nik']][$d['date']]['ASSIST OUT'][0]['scan']);
    
                    if ($d['status'] == '') {
                        $subMinutes = (new CalculateSubMinutes(Carbon::parse($assistOut)))->fromBeginShift();
                        
                        $d['workingHour'] = Carbon::parse($d['scan'])
                            ->addMinutes($subMinutes)
                            ->diffInMinutes($assistOut, true) / 60;
                    } elseif ($d['status'] === 'ASSIST IN') {
                        $leaveTime = $leaveTime = (new \App\Services\DetermineLeavingHour($d))->getLeavingTime();
    
                        $subMinutes = (new CalculateSubMinutes(Carbon::parse(Carbon::parse($d['scan']))))->toEndShift();
    
                        $d['workingHour'] = Carbon::parse($d['scan'])
                            ->addMinutes($subMinutes)
                            ->diffInMinutes($leaveTime, true) / 60;
                    } else {
                        $d['workingHour'] = 0;
                    }
                }
            } elseif (count($shift) > 1) {
                $d['workingHour'] = 'CEK KEMBALI DATANYA !';
            }
        }

        dispatch(new \App\Jobs\ProcessWorkingHourDataToCsv($this->data, $this->fileName));
    }
}
