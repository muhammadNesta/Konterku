<?php

use Illuminate\\Support\\Facades\\Artisan;

Artisan::command('konterku:about', function () {
    $this->comment('KonterKu - Sistem Manajemen Konter');
})->purpose('Menampilkan informasi singkat KonterKu');
