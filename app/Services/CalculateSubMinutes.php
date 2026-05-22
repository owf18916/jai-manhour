<?php

namespace App\Services;

use Carbon\Carbon;

class CalculateSubMinutes {
    protected $assistTime;
    protected $subMinutes = 0;

    public function __construct(Carbon $assistTime) {
        $this->assistTime = $assistTime;
    }

    public function fromBeginShift()
    {
        if ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(7)->minute(30)->second(0),
            Carbon::parse($this->assistTime)->hour(10)->minute(15)->second(0)
        )) {
            $this->subMinutes = 0;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(10)->minute(15)->second(1),
            Carbon::parse($this->assistTime)->hour(12)->minute(15)->second(0)
        )) {
            $this->subMinutes = 15;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(13)->minute(0)->second(0),
            Carbon::parse($this->assistTime)->hour(15)->minute(30)->second(0)
        )) {
            $this->subMinutes = 60;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(15)->minute(30)->second(1),
            Carbon::parse($this->assistTime)->hour(16)->minute(45)->second(0)
        )) {
            $this->subMinutes = 75;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(19)->minute(30)->second(0),
            Carbon::parse($this->assistTime)->hour(22)->minute(15)->second(0)
        )) {
            $this->subMinutes = 0;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(22)->minute(15)->second(1),
            Carbon::parse($this->assistTime)->addDay()->hour(0)->minute(15)->second(0)
        )) {
            $this->subMinutes = 15;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(1)->minute(0)->second(0),
            Carbon::parse($this->assistTime)->hour(3)->minute(30)->second(0)
        )) {
            $this->subMinutes = 60;
        }  elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(3)->minute(30)->second(1),
            Carbon::parse($this->assistTime)->hour(4)->minute(45)->second(0)
        )) {
            $this->subMinutes = 75;
        }

        return $this->subMinutes;
    }

    public function toEndShift()
    {
        if ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(7)->minute(30)->second(0),
            Carbon::parse($this->assistTime)->hour(10)->minute(15)->second(0)
        )) {
            $this->subMinutes = 75;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(10)->minute(15)->second(1),
            Carbon::parse($this->assistTime)->hour(12)->minute(15)->second(0)
        )) {
            $this->subMinutes = 60;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(13)->minute(0)->second(0),
            Carbon::parse($this->assistTime)->hour(15)->minute(30)->second(0)
        )) {
            $this->subMinutes = 15;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(15)->minute(30)->second(1),
            Carbon::parse($this->assistTime)->hour(16)->minute(45)->second(0)
        )) {
            $this->subMinutes = 0;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(19)->minute(30)->second(0),
            Carbon::parse($this->assistTime)->hour(22)->minute(15)->second(0)
        )) {
            $this->subMinutes = 75;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(22)->minute(15)->second(1),
            Carbon::parse($this->assistTime)->addDay()->hour(0)->minute(15)->second(0)
        )) {
            $this->subMinutes = 60;
        } elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(1)->minute(0)->second(0),
            Carbon::parse($this->assistTime)->hour(3)->minute(30)->second(0)
        )) {
            $this->subMinutes = 15;
        }  elseif ($this->assistTime->between(
            Carbon::parse($this->assistTime)->hour(3)->minute(30)->second(1),
            Carbon::parse($this->assistTime)->hour(4)->minute(45)->second(0)
        )) {
            $this->subMinutes = 0;
        }

        return $this->subMinutes;
    }
}