<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// use Illuminate\View\View;

// Route::get( '/', function () {
//     return view( 'welcome' );
// } );

// Route::get( '/jobs/', [ JobController::class, 'index' ] )->name( 'jobs' );

// Route::get( '/jobs/create/', [ JobController::class, 'create' ] )->name( 'jobsCreate' );
// Route::post( '/jobs/create/', [ JobController::class, 'store' ] );
// Route::get( '/jobs/{id}/', [ JobController::class, 'show' ] )->where( 'id', '[0-9]' );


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


Route::get( '/', [ HomeController::class, 'index' ] )->name( 'home' );
Route::resource( 'jobs', JobController::class );
