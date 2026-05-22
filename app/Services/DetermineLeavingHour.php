<?php

namespace App\Services;

use Carbon\Carbon;

class DetermineLeavingHour {
    public function __construct(protected $attendanceData) {}

    public function getLeavingTime() {
        if ($this->attendanceData['shift'] === 'SH1') {
            return Carbon::parse($this->attendanceData['scan'])->hour(16)->minute(45)->second(0);
        } else {
            $assistTime = Carbon::parse($this->attendanceData['scan']);
            $midnight = Carbon::parse($this->attendanceData['date'])->addDay();

            if($assistTime > $midnight) {
                return Carbon::parse($this->attendanceData['scan'])->hour(4)->minute(45)->second(0);
            } else {
                return Carbon::parse($this->attendanceData['scan'])->addDay()->hour(4)->minute(45)->second(0); 
            }
        }
    }
}