<?php
use Illuminate\Support\Facades\Route;

Route::group([
    'as' => 'admin.'
], function () {
    Route::view('/', 'app')->where('any', '.*')->name('login');
    Route::view('/{any}', 'app')->where('any', '.*')->name('any');
});
