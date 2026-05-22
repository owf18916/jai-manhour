<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
require app_path('Helpers/FileExistsHelper.php');

class Downloadable extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = ['file_existence'];

    public function getFileExistenceAttribute()
    {
        return fileExistsHelper($this->file);
    }
}
