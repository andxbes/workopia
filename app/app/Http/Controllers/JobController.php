<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class JobController extends Controller {
    public function index() {
        $title       = 'Available Jobs';
        $description = 'All Jobs';
        $jobs        = [
            'Web Developer',
            'Database Admin',
            'Software Engineer',
            'System Analyst'
        ];
        return View( 'jobs.index', compact( 'title', 'description', 'jobs' ) );
    }

    public function create() {
        return view( 'jobs.create' );
    }
    public function show( string $id ) {
        return view( 'jobs.show', compact( 'id' ) );
    }

    public function store( Request $request ) {
        $title       = $request->input( 'title' );
        $description = $request->input( 'description' );

        return "Title: $title , Description: $description";
    }
}
