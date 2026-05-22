<?php

use Illuminate\Support\Facades\Storage;

function fileExistsHelper($fileName) {
    // $fullPath = 'C:\laragon\www\jai-manhour\public\storage\\'.$fileName;

    // return file_exists($fullPath) ? true : false;

    return Storage::disk('public')->exists($fileName);
}