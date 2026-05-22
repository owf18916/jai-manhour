<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class WorkingHoursCalculator {
    protected $shiftSchedules;
    protected $abstains;
    protected $data;

    public function __construct($data)
    {
        // List of special statuses
        $this->abstains = [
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

        $this->data = $data;
    }

    public function processWorkingHours()
    {
        $attendances = $this->groupByAttendance();

        foreach ($this->data as &$d) {
            $d['workingHour'] = 8; // Default working hours

            $totalScanByDate = $attendances[$d['nik']][$d['date']];
            $scanCount = count($totalScanByDate);
            $shift = array_column($totalScanByDate->toArray(), 'shift');

            if ($this->isOvertimeIn($d['status'])) {
                $this->setOvertimeHours($d);
            } elseif ($this->isAbstain($d['status'])) {
                $this->setAbstainHours($d);
            } else {
                $this->handleScans($d, $scanCount, $totalScanByDate, $attendances);
            }

            if (count($shift) > 1) {
                $this->setCheckDataWarning($d);
            }
        }

        return $this->data;
    }

    protected function groupByAttendance()
    {
        return (new Collection($this->data))->groupBy(['nik', 'date', 'status']);
    }

    protected function isOvertimeIn($status)
    {
        return $status === 'OVERTIME IN';
    }

    protected function isAbstain($status)
    {
        return in_array($status, $this->abstains);
    }

    protected function setOvertimeHours(&$d)
    {
        $d['overtimeHour'] = 1.75;
        $d['workingHour'] = 0;
    }

    protected function setAbstainHours(&$d)
    {
        $d['workingHour'] = 8;
    }

    protected function handleScans(&$d, $scanCount, $totalScanByDate, $attendances)
    {
        if ($scanCount === 2) {
            $this->handleTwoScans($d, $totalScanByDate);
        } elseif ($scanCount > 2 && $scanCount <= 4) {
            $this->handleMultipleScans($d, $attendances);
        }
    }

    protected function handleTwoScans(&$d, $totalScanByDate)
    {
        $status = array_keys($totalScanByDate->toArray());
        $abstains = array_intersect($status, $this->abstains);

        if (count($abstains) > 0 && in_array($d['status'], ['', ' '])) {
            $d['workingHour'] = 0;
        } elseif (count($status) === 1) {
            $this->setCheckDataWarning($d);
        } else {
            $d['workingHour'] = 8;
        }
    }

    protected function handleMultipleScans(&$d, $attendances)
    {
        if (!isset($attendances[$d['nik']][$d['date']]['ASSIST OUT'])) {
            $this->setCheckDataWarning($d);
            
            return;
        }

        $assistOutScans = $attendances[$d['nik']][$d['date']]['ASSIST OUT'];
        $totalWorkingHours = 0;

        foreach ($assistOutScans as $assistOut) {
            $assistOutTime = Carbon::parse($assistOut['scan']);

            if ($d['status'] == '') {
                $subMinutes = (new CalculateSubMinutes($assistOutTime))->fromBeginShift();
                $workingHours = $this->calculateWorkingHours($d, $assistOutTime, $subMinutes);
            } elseif ($d['status'] === 'ASSIST IN') {
                $leaveTime = (new \App\Services\DetermineLeavingHour($d))->getLeavingTime();
                $subMinutes = (new CalculateSubMinutes($leaveTime))->toEndShift();
                $workingHours = $this->calculateWorkingHours($d, $leaveTime, $subMinutes);
            } else {
                $workingHours = 0;
            }

            $totalWorkingHours += $workingHours;

            // Ensure the total working hours do not exceed 8 hours
            // if ($totalWorkingHours >= 8) {
            //     $totalWorkingHours = 8;
            //     break;
            // }
        }

        $d['workingHour'] = $totalWorkingHours;
    }

    protected function hasAssistOut($attendance)
    {
        return isset($attendance['ASSIST OUT']);
    }

    protected function getAssistOutTime($attendance)
    {
        return Carbon::parse($attendance['ASSIST OUT'][0]['scan']);
    }

    protected function calculateWorkingHours(&$d, $leavingTime, $subMinutes)
    {
        return Carbon::parse($d['scan'])
            ->addMinutes($subMinutes)
            ->diffInMinutes($leavingTime, true) / 60;
    }

    protected function setCheckDataWarning(&$d)
    {
        $d['workingHour'] = 'CEK KEMBALI DATANYA !';
    }
}
