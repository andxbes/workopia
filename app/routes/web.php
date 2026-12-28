<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get( '/', function () {
    return view( 'welcome' );
} );


Route::get( '/jobs/', function () {
    return "Available jobs";
} )->name( 'jobs' );


Route::get( '/test/', function ( Request $request ) {
    return [
        'method'    => $request->method(),
        'url'       => $request->url(),
        'path'      => $request->path(),
        'fullUrl'   => $request->fullUrl(),
        'ip'        => $request->ip(),
        'userAgent' => $request->userAgent(),
        'header'    => $request->header(),
    ];
} );


