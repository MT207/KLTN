<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiDocsController extends Controller
{
    /**
     * Display API documentation for frontend developers.
     */
    public function index(Request $request)
    {
        return view('api.docs');
    }
}
