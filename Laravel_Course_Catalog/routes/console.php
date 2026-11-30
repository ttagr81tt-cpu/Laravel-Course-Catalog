<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-assignment', function () {
    $this->comment('Course Catalog assignment');
})->purpose('Display assignment information');