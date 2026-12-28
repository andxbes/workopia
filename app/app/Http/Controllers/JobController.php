<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $title       = 'Available Jobs';
        $description = 'All Jobs';
        $jobs        = [
            'Web Developer',
            'Database Admin',
            'Software Engineer',
            'System Analyst'
        ];
        return view( 'jobs.index', compact( 'title', 'description', 'jobs' ) );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return view( 'jobs.create' );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store( Request $request ) {
        $title       = $request->input( 'title' );
        $description = $request->input( 'description' );

        return "Title: $title , Description: $description";
    }

    /**
     * Display the specified resource.
     */
    public function show( string $id ) {
        return view( 'jobs.show', compact( 'id' ) );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( string $id ) {
        $title       = $request->input( 'title' );
        $description = $request->input( 'description' );

        return "Title: $title , Description: $description, ID: $id";
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( Request $request, string $id ) {
        $title       = $request->input( 'title' );
        $description = $request->input( 'description' );

        return "Title: $title , Description: $description, ID: $id";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( string $id ) {
        return "Remove ID: $id";
    }
}
