<?php

use Illuminate\Support\Facades\Route;


Route::group([
    'namespace' => 'Api\Http\Controllers',
    'middleware' => 'verify-request'
], function () {
    Route::group([
        'prefix' => 'forms',
    ], function () {
        Route::post('', 'FormController@store');
    });
});