<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index(): View {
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
    public function create(): View {
        return view( 'jobs.create' );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store( Request $request ): string {
        $title       = $request->input( 'title' );
        $description = $request->input( 'description' );

        return "Title: $title , Description: $description";
    }

    /**
     * Display the specified resource.
     */
    public function show( string $id ): View {
        return view( 'jobs.show', compact( 'id' ) );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( Request $request, string $id ): string {
        $title       = $request->input( 'title' );
        $description = $request->input( 'description' );

        return "Title: $title , Description: $description, ID: $id";
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( Request $request, string $id ): string {
        $title       = $request->input( 'title' );
        $description = $request->input( 'description' );

        return "Title: $title , Description: $description, ID: $id";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( string $id ): string {
        return "Remove ID: $id";
    }
}
