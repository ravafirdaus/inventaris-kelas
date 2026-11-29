<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Demo / Bypass Time Check
    |--------------------------------------------------------------------------
    |
    | Jika true, pengecekan rentang waktu jadwal saat peminjaman dilewati.
    | Berguna saat presentasi atau pengujian.
    |
    */

    'bypass_time_check' => (bool) env('DEMO_BYPASS_TIME_CHECK', false),

];
