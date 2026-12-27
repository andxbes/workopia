<?php

use Illuminate\Support\Facades\Route;

Route::get( '/', function () {
    return view( 'welcome' );
} );


Route::get( '/jobs/', function () {
    return "Available jobs";
} )->name( 'jobs' );

Route::get( '/user/{id}', function ( string $id ) {
    return 'User ' . $id;
} )->where( 'id', '[0-9]+' );



Route::get( '/posts/{post}/comments/{comment}', function ( string $postId, string $commentId ) {
    return 'Post' . $postId . 'Comment' . $commentId;
} );
