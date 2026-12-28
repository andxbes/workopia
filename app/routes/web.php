<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get( '/', function () {
    return view( 'welcome' );
} );


Route::get( '/jobs/', function () {
    return view( 'jobs.index' );
} )->name( 'jobs' );

Route::get( '/jobs/create/', function () {
    return view( 'jobs.create' );
} );


// Route::get( '/test/', function ( Request $request ) {
//     return [
//         'method'    => $request->method(),
//         'url'       => $request->url(),
//         'path'      => $request->path(),
//         'fullUrl'   => $request->fullUrl(),
//         'ip'        => $request->ip(),
//         'userAgent' => $request->userAgent(),
//         'header'    => $request->header(),
//     ];
// } );

// Route::get( '/test2/', function () {
//     return response()->json( [ 'name' => 'John Doe' ] )->cookie( 'name', 'Brand' );
// } );

// Route::get( '/download/', function () {
//     return response()->download( public_path( 'favicon.ico' ) );
// } );

// Route::get( '/read-cookie/', function ( Request $request ) {
//     $cookieValue = $request->cookie( 'name' );
//     return response()->json( [ 'cookie' => $cookieValue ] );
// } );


