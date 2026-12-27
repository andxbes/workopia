<?php

use Illuminate\Support\Facades\Route;

Route::get( '/', function () {
    return view( 'welcome' );
} );


Route::get( '/jobs/', function () {
    return "Available jobs";
} )->name( 'jobs' );

Route::get( '/test/', function () {
    $url = route( 'jobs' );
    return '<a href="' . $url . '">Click Here</a>';
} );


Route::match( [ 'get', 'post' ], '/submit/', function () {
    return "Submitted";
} );


Route::get( '/api/users/', function () {
    $url = route( 'jobs' );
    return [
        [ 'user' => 'Vasya' ],
        [ 'user' => 'Nastia' ],
    ];
} );
