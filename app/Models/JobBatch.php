<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobBatch extends Model
{
    use HasFactory;

    protected $table = 'job_batches';
    protected $primaryKey = 'id';
    protected $keyType = 'string';

    protected $appends = ['status'];

    public function getStatusAttribute()
    {
        if ($this->pending_jobs > 0 && is_null($this->cancelled_at)) {
            return 'Sedang diproses';
        } elseif (!is_null($this->cancelled_at)) {
            return 'Proses gagal';
        } elseif (!is_null($this->finished_at) && $this->pending_jobs === 0 && $this->failed_jobs === 0) {
            return 'Proses berhasil';
        }
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(UserJob::class, 'job_batches_id', 'id');
    }
}
