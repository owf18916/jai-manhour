<?php

namespace App\Livewire;

use App\Models\UserJob;
use App\Traits\WithSorting;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;
use Livewire\WithPagination;

class AttendanceTable extends Component
{
    use WithPagination;
    use WithSorting;

    public 
        $job_batches_id,
        $name,
        $paginate = 5,
        $sortBy = 'id',
        $sortDirection = 'desc';

    public function mount()
    {
        $this->job_batches_id = '';
        $this->name = '';
    }
    
    public function render()
    {
        return view('livewire.attendance-table', [
            'jobs' => UserJob::with(['downloadables','batch'])
                ->whereHas('batch', function (Builder $builder) {
                    $builder->where('id','like', '%'.$this->job_batches_id.'%')
                        ->where('name','like', '%'.$this->name.'%');
                })
                ->orderBy($this->sortBy, $this->sortDirection)
                ->simplePaginate($this->paginate)
        ]);
    }
}
